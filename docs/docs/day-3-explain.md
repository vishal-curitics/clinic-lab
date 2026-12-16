# Encounter Query Performance

## Before Index

Query:

```sql
EXPLAIN (ANALYZE, BUFFERS)
SELECT id, member_id, service_date, status
FROM encounters
WHERE tenant_id = 3
  AND service_date BETWEEN '2025-03-01' AND '2025-03-31'
  AND deleted_at IS NULL
ORDER BY service_date;

//otput
"Sort  (cost=351.23..351.45 rows=90 width=30) (actual time=0.368..0.371 rows=90 loops=1)"
"  Sort Key: service_date"
"  Sort Method: quicksort  Memory: 29kB"
"  Buffers: shared hit=148"
"  ->  Bitmap Heap Scan on encounters  (cost=43.31..348.31 rows=90 width=30) (actual time=0.065..0.353 rows=90 loops=1)"
"        Recheck Cond: (tenant_id = 3)"
"        Filter: ((deleted_at IS NULL) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date))"
"        Rows Removed by Filter: 1910"
"        Heap Blocks: exact=141"
"        Buffers: shared hit=148"
"        ->  Bitmap Index Scan on encounters_tenant_id_member_id_index  (cost=0.00..43.28 rows=2000 width=0) (actual time=0.049..0.049 rows=2000 loops=1)"
"              Index Cond: (tenant_id = 3)"
"              Buffers: shared hit=7"
"Planning Time: 0.086 ms"
"Execution Time: 0.396 ms"

\\after indexing
"Sort  (cost=196.16..196.38 rows=90 width=30) (actual time=0.095..0.098 rows=90 loops=1)"
"  Sort Key: service_date"
"  Sort Method: quicksort  Memory: 29kB"
"  Buffers: shared hit=69"
"  ->  Bitmap Heap Scan on encounters  (cost=5.43..193.24 rows=90 width=30) (actual time=0.023..0.076 rows=90 loops=1)"
"        Recheck Cond: ((tenant_id = 3) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date) AND (deleted_at IS NULL))"
"        Heap Blocks: exact=67"
"        Buffers: shared hit=69"
"        ->  Bitmap Index Scan on encounters_tenant_service_date_idx  (cost=0.00..5.41 rows=90 width=0) (actual time=0.014..0.014 rows=90 loops=1)"
"              Index Cond: ((tenant_id = 3) AND (service_date >= '2025-03-01'::date) AND (service_date <= '2025-03-31'::date))"
"              Buffers: shared hit=2"
"Planning:"
"  Buffers: shared hit=43"
"Planning Time: 0.208 ms"
"Execution Time: 0.128 ms"