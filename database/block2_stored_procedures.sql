-- ============================================================
-- Block 2: Customer Management & Marketing
-- Stored Procedure: sp_delete_customer
-- Called by: CustomerController::destroy()
-- Business Rule: Cannot delete a customer who is assigned to
--   any marketing officer (entry in marketing_assignments).
-- Returns: result = 0 → deleted OK | result = 1 → blocked
-- WP2 Project — Arab International University 2025–2026
-- ============================================================

DROP PROCEDURE IF EXISTS sp_delete_customer;

CREATE PROCEDURE sp_delete_customer(IN p_id BIGINT UNSIGNED)
BEGIN
    DECLARE v_linked INT DEFAULT 0;

    -- التحقق من وجود تعيينات تسويقية للمستخدم
    SELECT COUNT(*) INTO v_linked
    FROM marketing_assignments
    WHERE customer_id = p_id;

    IF v_linked > 0 THEN
        -- العودة بالقيمة 1 (ممنوع الحذف)
        SELECT 1 AS result;
    ELSE
        -- الحذف الآمن
        DELETE FROM offer_personal_information WHERE personal_information_id = p_id;
        DELETE FROM personal_information         WHERE id = p_id;
        -- العودة بالقيمة 0 (تم الحذف بنجاح)
        SELECT 0 AS result;
    END IF;
END;

-- ============================================================
-- Supporting lookup data for Block 2
-- (Run after migrations — can also be placed in DatabaseSeeder)
-- ============================================================

-- Customer Types
INSERT IGNORE INTO customer_types (name, created_at, updated_at) VALUES
    ('Regular', NOW(), NOW()),
    ('VIP',     NOW(), NOW());

-- Customer Statuses
INSERT IGNORE INTO customer_statuses (name, created_at, updated_at) VALUES
    ('Active',   NOW(), NOW()),
    ('Inactive', NOW(), NOW()),
    ('Pending',  NOW(), NOW()),
    ('Blocked',  NOW(), NOW());

-- Sample Offers / Gifts
INSERT IGNORE INTO offers (name, details, start_date, end_date, status, created_at, updated_at) VALUES
    ('Exclusive 20% Discount',   'A personal discount code valid on all premium product lines.', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 MONTH), 'Active', NOW(), NOW()),
    ('Free Delivery Bundle',     'Complimentary delivery on any purchase above $50 for a month.', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), 'Active', NOW(), NOW()),
    ('Loyalty Anniversary Gift', 'A curated gift set celebrating 1 year of VIP membership.',      CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR),  'Active', NOW(), NOW()),
    ('Early Access Pass',        'Priority access to new product launches 48 hours early.',        CURDATE(), NULL,                                   'Active', NOW(), NOW()),
    ('Birthday Surprise Box',    'A personalised gift delivered on the customer birthday month.',   CURDATE(), NULL,                                   'Active', NOW(), NOW());
