<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldsToOrders extends Migration
{
    public function up()
    {
        $fields = [
            'no_telp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'after'      => 'full_name' // letakkan setelah full_name
            ],
            'province_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'order_date'
            ],
            'city_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'province_id'
            ],
        ];

        // Tambah kolom ke tabel orders
        $this->forge->addColumn('orders', $fields);

    }

    public function down()
    {
        {
        $this->forge->dropColumn('orders', ['no_telp', 'province_id', 'city_id']);
    }
    }
}
