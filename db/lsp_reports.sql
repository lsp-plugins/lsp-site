CREATE VIEW v_orders
AS
SELECT
  o.id, o.remote_id, o.created_time, o.status AS status_id, os.name AS status, (o.amount / 100000) AS cost,
  p.name product, (oi.amount / 100000) as product_cost, 
  CAST(oi.version_raw/1000000 AS INT) || '.' || CAST((oi.version_raw/1000)%1000 AS INT) || '.' '' || CAST(oi.version_raw%1000 AS INT) product_version
FROM lsp_clients.orders o
INNER JOIN lsp_clients.order_status os
ON os.id = o.status
INNER JOIN lsp_clients.order_item oi
ON oi.order_id = o.id
INNER JOIN lsp_shop.product p
ON p.id = oi.product_id;
