USE amr_payroll;

ALTER TABLE workers
  ADD COLUMN IF NOT EXISTS first_name VARCHAR(80) NOT NULL DEFAULT '' AFTER name,
  ADD COLUMN IF NOT EXISTS middle_initial VARCHAR(10) NOT NULL DEFAULT '' AFTER first_name,
  ADD COLUMN IF NOT EXISTS last_name VARCHAR(80) NOT NULL DEFAULT '' AFTER middle_initial;

UPDATE workers
SET
  first_name = CASE
    WHEN first_name <> '' THEN first_name
    ELSE SUBSTRING_INDEX(TRIM(name), ' ', 1)
  END,
  last_name = CASE
    WHEN last_name <> '' THEN last_name
    WHEN LOCATE(' ', TRIM(name)) > 0 THEN TRIM(SUBSTRING(TRIM(name), LOCATE(' ', TRIM(name)) + 1))
    ELSE ''
  END
WHERE first_name = '' OR last_name = '';
