-- Menu details from the client (Pastil sa Daet). Optional: run this in phpMyAdmin
-- (database pastil_db > SQL tab), or enter the same items from Admin > Products.
-- Safe to run more than once: it updates items that exist and only adds the missing ones.
-- Photos are not included. Add them from Admin > Products > Edit.

-- 1) Fix price and description of the pastil items already on the menu
UPDATE products SET price = 29.00, description = '1 rice and chicken pastil.'
 WHERE name IN ('Regular Pastil', 'Pastil Regular');
UPDATE products SET price = 39.00, description = '1 rice, chicken pastil and egg.'
 WHERE name = 'Pastil with Egg';
UPDATE products SET price = 55.00, description = '2 rice and chicken pastil.'
 WHERE name = 'Pastil Duo';
UPDATE products SET price = 69.00,
       description = '1 rice and chicken pastil with salted egg, cucumber salsa, scrambled egg and fried talong.'
 WHERE name IN ('Pastil Overload', 'Pastil overload');

-- 2) Add the items that are not on the menu yet
INSERT INTO products (category_id, name, description, price)
SELECT c.id, 'Pastil Overload',
       '1 rice and chicken pastil with salted egg, cucumber salsa, scrambled egg and fried talong.', 69.00
  FROM categories c
 WHERE c.slug = 'pastil'
   AND NOT EXISTS (SELECT 1 FROM products WHERE name IN ('Pastil Overload', 'Pastil overload'));

INSERT INTO products (category_id, name, description, price)
SELECT c.id, v.name, v.description, v.price
  FROM categories c
  JOIN (SELECT 'Rice' AS name, 'Extra rice.' AS description, 10.00 AS price
        UNION ALL SELECT 'Egg', 'Extra egg.', 15.00
        UNION ALL SELECT 'Fried Talong (10 pcs)', '10 pieces of fried talong.', 15.00
        UNION ALL SELECT 'Scrambled Egg', 'Extra scrambled egg.', 15.00
        UNION ALL SELECT 'Salted Egg (half)', 'Half of a salted egg.', 15.00
        UNION ALL SELECT 'Cucumber Salsa', 'Extra cucumber salsa.', 15.00) v
 WHERE c.slug = 'add-ons'
   AND NOT EXISTS (SELECT 1 FROM products p WHERE p.name = v.name);
