<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DashboardCteService
{
    public function dashboardData(): array
    {
        return [
            'summary' => $this->summary(),
            'monthly_trend' => $this->monthlyTrend(),
            'category_sales' => $this->categorySales(),
            'top_products' => $this->topProducts(),
            'payment_methods' => $this->paymentMethods(),
        ];
    }

    public static function emptyDashboard(): array
    {
        return [
            'summary' => [
                'total_transactions' => 0,
                'total_revenue' => 0,
                'total_items_sold' => 0,
                'average_transaction' => 0,
            ],
            'monthly_trend' => [],
            'category_sales' => [],
            'top_products' => [],
            'payment_methods' => [],
        ];
    }

    private function summary(): array
    {
        $sql = <<<SQL
            WITH sales_summary AS (
                SELECT
                    s.id AS sale_id,
                    SUM(sd.subtotal) AS transaction_total,
                    SUM(sd.quantity) AS total_items
                FROM sales s
                INNER JOIN sale_details sd ON sd.sale_id = s.id
                GROUP BY s.id
            )
            SELECT
                COUNT(sale_id) AS total_transactions,
                COALESCE(SUM(transaction_total), 0) AS total_revenue,
                COALESCE(SUM(total_items), 0) AS total_items_sold,
                COALESCE(AVG(transaction_total), 0) AS average_transaction
            FROM sales_summary
        SQL;

        $row = DB::selectOne($sql);

        return [
            'total_transactions' => (int) ($row->total_transactions ?? 0),
            'total_revenue' => (float) ($row->total_revenue ?? 0),
            'total_items_sold' => (int) ($row->total_items_sold ?? 0),
            'average_transaction' => (float) ($row->average_transaction ?? 0),
        ];
    }

    private function monthlyTrend(): array
    {
        $sql = <<<SQL
            WITH sales_summary AS (
                SELECT
                    s.id AS sale_id,
                    DATE_FORMAT(s.sale_date, '%Y-%m') AS month_key,
                    DATE_FORMAT(s.sale_date, '%b %Y') AS month_label,
                    SUM(sd.subtotal) AS transaction_total
                FROM sales s
                INNER JOIN sale_details sd ON sd.sale_id = s.id
                GROUP BY s.id, month_key, month_label
            ),
            monthly_trend AS (
                SELECT
                    month_key,
                    month_label,
                    COUNT(sale_id) AS total_transactions,
                    SUM(transaction_total) AS total_revenue
                FROM sales_summary
                GROUP BY month_key, month_label
            )
            SELECT month_label, total_revenue, total_transactions
            FROM monthly_trend
            ORDER BY month_key ASC
        SQL;

        return collect(DB::select($sql))->map(fn ($row) => [
            'month_label' => $row->month_label,
            'total_revenue' => (float) $row->total_revenue,
            'total_transactions' => (int) $row->total_transactions,
        ])->all();
    }

    private function categorySales(): array
    {
        $sql = <<<SQL
            WITH category_sales AS (
                SELECT
                    c.name AS category_name,
                    SUM(sd.subtotal) AS total_revenue,
                    SUM(sd.quantity) AS total_quantity
                FROM sale_details sd
                INNER JOIN products p ON p.id = sd.product_id
                INNER JOIN categories c ON c.id = p.category_id
                GROUP BY c.id, c.name
            )
            SELECT category_name, total_revenue, total_quantity
            FROM category_sales
            ORDER BY total_revenue DESC
        SQL;

        return collect(DB::select($sql))->map(fn ($row) => [
            'category_name' => $row->category_name,
            'total_revenue' => (float) $row->total_revenue,
            'total_quantity' => (int) $row->total_quantity,
        ])->all();
    }

    private function topProducts(): array
    {
        $sql = <<<SQL
            WITH product_sales AS (
                SELECT
                    p.name AS product_name,
                    c.name AS category_name,
                    SUM(sd.quantity) AS total_quantity,
                    SUM(sd.subtotal) AS total_revenue
                FROM sale_details sd
                INNER JOIN products p ON p.id = sd.product_id
                INNER JOIN categories c ON c.id = p.category_id
                GROUP BY p.id, p.name, c.name
            ),
            ranked_products AS (
                SELECT
                    product_name,
                    category_name,
                    total_quantity,
                    total_revenue,
                    ROW_NUMBER() OVER (ORDER BY total_quantity DESC, total_revenue DESC) AS product_rank
                FROM product_sales
            )
            SELECT product_name, category_name, total_quantity, total_revenue
            FROM ranked_products
            WHERE product_rank <= 10
            ORDER BY product_rank ASC
        SQL;

        return collect(DB::select($sql))->map(fn ($row) => [
            'product_name' => $row->product_name,
            'category_name' => $row->category_name,
            'total_quantity' => (int) $row->total_quantity,
            'total_revenue' => (float) $row->total_revenue,
        ])->all();
    }

    private function paymentMethods(): array
    {
        $sql = <<<SQL
            WITH transaction_totals AS (
                SELECT
                    s.id AS sale_id,
                    s.payment_method,
                    SUM(sd.subtotal) AS transaction_total
                FROM sales s
                INNER JOIN sale_details sd ON sd.sale_id = s.id
                GROUP BY s.id, s.payment_method
            ),
            payment_summary AS (
                SELECT
                    payment_method,
                    COUNT(sale_id) AS total_transactions,
                    SUM(transaction_total) AS total_revenue
                FROM transaction_totals
                GROUP BY payment_method
            )
            SELECT payment_method, total_transactions, total_revenue
            FROM payment_summary
            ORDER BY total_transactions DESC
        SQL;

        return collect(DB::select($sql))->map(fn ($row) => [
            'payment_method' => $row->payment_method,
            'total_transactions' => (int) $row->total_transactions,
            'total_revenue' => (float) $row->total_revenue,
        ])->all();
    }
}
