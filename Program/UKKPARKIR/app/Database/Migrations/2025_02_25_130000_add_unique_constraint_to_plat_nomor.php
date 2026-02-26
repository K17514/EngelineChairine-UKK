<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueConstraintToPlatNomor extends Migration
{
    public function up()
    {
        // First, identify and handle any existing duplicates
        $this->handleExistingDuplicates();
        
        // Add unique constraint
        $this->forge->addColumn('tb_kendaraan', [
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
                'first' => true
            ]
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('plat_nomor', 'unique_plat_nomor');
        $this->forge->processIndexes('tb_kendaraan');
    }

    public function down()
    {
        // Remove unique constraint
        $this->forge->dropKey('tb_kendaraan', 'unique_plat_nomor');
        $this->forge->dropColumn('tb_kendaraan', 'id');
    }

    private function handleExistingDuplicates()
    {
        $db = \Config\Database::connect();
        
        // Find duplicate plates
        $duplicates = $db->query("
            SELECT plat_nomor, COUNT(*) as count 
            FROM tb_kendaraan 
            GROUP BY plat_nomor 
            HAVING count > 1
        ")->getResult();
        
        foreach ($duplicates as $duplicate) {
            // Keep the first record, mark others for review
            $records = $db->query("
                SELECT * FROM tb_kendaraan 
                WHERE plat_nomor = ? 
                ORDER BY id_kendaraan ASC
            ", [$duplicate->plat_nomor])->getResult();
            
            // Update duplicates to append suffix
            for ($i = 1; $i < count($records); $i++) {
                $newPlat = $records[$i]->plat_nomor . '_DUP' . $i;
                $db->query("
                    UPDATE tb_kendaraan 
                    SET plat_nomor = ? 
                    WHERE id_kendaraan = ?
                ", [$newPlat, $records[$i]->id_kendaraan]);
            }
        }
    }
}
