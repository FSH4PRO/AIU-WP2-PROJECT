<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class StoreService
{
    public function createStore(array $data, ?UploadedFile $brochure = null): Store
    {
        $storeData = Arr::only($data, ['name', 'city', 'address', 'phone']);

        if ($brochure) {
            $storeData['brochure'] = $this->uploadBrochure($brochure);
        }

        $store = Store::create($storeData);
        $this->syncEmployees($store, $data['manager_id'] ?? null, $data['staff_ids'] ?? []);

        return $store;
    }

    public function updateStore(Store $store, array $data, ?UploadedFile $brochure = null): Store
    {
        $storeData = Arr::only($data, ['name', 'city', 'address', 'phone']);

        if ($brochure) {
            $this->deleteBrochure($store->brochure);
            $storeData['brochure'] = $this->uploadBrochure($brochure);
        }

        $store->update($storeData);
        $this->syncEmployees($store, $data['manager_id'] ?? null, $data['staff_ids'] ?? []);

        return $store;
    }

    public function deleteStore(Store $store): void
    {
        if ($store->products()->count() > 0 || $store->warehouses()->count() > 0) {
            throw new \RuntimeException('Cannot delete store because it is linked to a warehouse or product.');
        }

        $this->deleteBrochure($store->brochure);
        $store->products()->detach();
        $store->warehouses()->detach();
        Employee::where('store_id', $store->id)->update(['store_id' => null]);
        $store->delete();
    }

    protected function uploadBrochure(UploadedFile $file): string
    {
        $destination = public_path('uploads/brochures');

        if (! file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        return 'uploads/brochures/' . $filename;
    }

    protected function deleteBrochure(?string $brochure): void
    {
        if ($brochure && file_exists(public_path($brochure))) {
            unlink(public_path($brochure));
        }
    }

    protected function syncEmployees(Store $store, ?int $managerId, array $staffIds): void
    {
        Employee::where('store_id', $store->id)->update(['store_id' => null]);

        $employeeIds = array_filter(array_unique(array_merge(
            $managerId ? [(int) $managerId] : [],
            array_map('intval', $staffIds)
        )));

        if (! empty($employeeIds)) {
            Employee::whereIn('id', $employeeIds)->update(['store_id' => $store->id]);
        }
    }
}
