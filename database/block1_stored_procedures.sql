DROP PROCEDURE IF EXISTS sp_delete_employee;

CREATE PROCEDURE sp_delete_employee(IN p_emp_id BIGINT UNSIGNED)
BEGIN
    DECLARE v_is_manager_warehouse INT DEFAULT 0;
    DECLARE v_is_manager_store     INT DEFAULT 0;
    DECLARE v_user_id             BIGINT UNSIGNED;

    -- 1. جلب الـ user_id المرتبط بهذا الموظف قبل الحذف
    SELECT user_id INTO v_user_id FROM personal_information WHERE id = p_emp_id;

    -- 2. التحقق إذا كان الموظف مديراً لمستودع
    SELECT COUNT(*) INTO v_is_manager_warehouse 
    FROM warehouses 
    WHERE manager_id = p_emp_id;

    -- 3. التحقق إذا كان الموظف مديراً لفرع (Store)
    SELECT COUNT(*) INTO v_is_manager_store 
    FROM stores 
    WHERE manager_id = p_emp_id;

    -- 4. منطق اتخاذ القرار
    IF v_is_manager_warehouse > 0 THEN
        -- الموظف مدير مستودع، ممنوع الحذف
        SELECT 1 AS result;
    ELSEIF v_is_manager_store > 0 THEN
        -- الموظف مدير متجر، ممنوع الحذف
        SELECT 2 AS result;
    ELSE
        -- مسموح الحذف: نبدأ بحذف الموظف ثم المستخدم المرتبط به
        DELETE FROM personal_information WHERE id = p_emp_id;
        
        IF v_user_id IS NOT NULL THEN
            DELETE FROM users WHERE id = v_user_id;
        END IF;
        
        -- نجاح الحذف
        SELECT 0 AS result;
    END IF;
END;