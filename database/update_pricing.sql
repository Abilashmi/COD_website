-- One-time migration for existing databases. Back up the database first.
-- Adds website display data only; it does not change Shopify app billing.
ALTER TABLE pricing_plans
  ADD COLUMN transaction_fee_percent DECIMAL(5,2) NOT NULL DEFAULT 0
  AFTER annual_price;

UPDATE pricing_plans
SET monthly_price = 0, annual_price = 0, transaction_fee_percent = 1.25,
    order_limit = NULL, is_active = 1, sort_order = 0
WHERE plan_key = 'free';

UPDATE pricing_plans
SET monthly_price = 9, annual_price = 90, transaction_fee_percent = 1.00,
    order_limit = NULL, is_active = 1, sort_order = 1
WHERE plan_key = 'lite';

UPDATE pricing_plans
SET monthly_price = 29, annual_price = 290, transaction_fee_percent = 0.50,
    order_limit = NULL, is_active = 1, sort_order = 2
WHERE plan_key = 'starter';

UPDATE pricing_plans
SET monthly_price = 59, annual_price = 590, transaction_fee_percent = 0.25,
    order_limit = NULL, is_active = 1, sort_order = 3
WHERE plan_key = 'growth';

UPDATE pricing_plans
SET monthly_price = 99, annual_price = 990, transaction_fee_percent = 0.00,
    order_limit = NULL, is_active = 1, sort_order = 4
WHERE plan_key = 'scale';

UPDATE pricing_plans
SET is_active = 0
WHERE plan_key IN ('pro', 'enterprise');

INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'pricing_note',
  'Every plan includes every COD feature and unlimited COD orders. Transaction fee rates vary by plan.'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
