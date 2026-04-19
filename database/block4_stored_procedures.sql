-- ============================================================
-- Block 4: Warehouse Management
-- Stored Procedure: sp_delete_warehouse
-- Called by: WarehouseController::destroy()
-- Business Rule: Cannot delete a warehouse that is linked to
--   any store (warehouse_store) OR any product (warehouse_product).
-- Returns: result = 0 → deleted OK
--          result = 1 → blocked (linked to store)
--          result = 2 → blocked (linked to product)
-- WP2 Project — Arab International University 2025–2026
-- ============================================================
DROP PROCEDURE IF EXISTS sp_delete_warehouse;

CREATE PROCEDURE sp_delete_warehouse(IN p_id BIGINT UNSIGNED)
BEGIN
    DECLARE v_store_links   INT DEFAULT 0;
    DECLARE v_product_links INT DEFAULT 0;

    -- حساب الارتباطات
    SELECT COUNT(*) INTO v_store_links FROM warehouse_store WHERE warehouse_id = p_id;
    SELECT COUNT(*) INTO v_product_links FROM warehouse_product WHERE warehouse_id = p_id;

    IF v_store_links > 0 THEN
        -- بدلاً من SET، نستخدم SELECT لإرجاع القيمة فوراً
        SELECT 1 AS result;
    ELSEIF v_product_links > 0 THEN
        SELECT 2 AS result;
    ELSE
        -- الحذف الفعلي
        DELETE FROM warehouses WHERE id = p_id;
        SELECT 0 AS result;
    END IF;
END;
-- تنتهي بفاصلة منقوطة عادية
-- ============================================================
-- Sample Warehouse Data (run after migrate --seed)
-- ============================================================
INSERT IGNORE INTO warehouses (
        name,
        city,
        address,
        phone,
        brochure,
        created_at,
        updated_at
    )
VALUES (
        'مستودع دمشق المركزي',
        'دمشق',
        'المنطقة الصناعية، حي 4، دمشق',
        '0112345678',
        NULL,
        NOW(),
        NOW()
    ),
    (
        'مستودع حلب الشمالي',
        'حلب',
        'المنطقة الحرة، حلب',
        '0213456789',
        NULL,
        NOW(),
        NOW()
    ),
    (
        'مستودع حمص الإقليمي',
        'حمص',
        'منطقة الخدمات اللوجستية، حمص',
        '0314567890',
        NULL,
        NOW(),
        NOW()
    ),
    (
        'مستودع اللاذقية الساحلي',
        'اللاذقية',
        'منطقة الميناء الصناعي، اللاذقية',
        '0415678901',
        NULL,
        NOW(),
        NOW()
    ),
    (
        'مستودع طرطوس',
        'طرطوس',
        'الطريق الساحلي كيلو 5، طرطوس',
        '0436789012',
        NULL,
        NOW(),
        NOW()
    );