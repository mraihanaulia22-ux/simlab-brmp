<?php

namespace Database\Seeders;

use App\Models\TestType;
use Illuminate\Database\Seeder;

/**
 * Seeder 72 parameter pengujian resmi sesuai formulir FM 8.2.1 - DPA (Revisi 3, 30 April 2026).
 * Aman dijalankan berulang kali (updateOrCreate berdasarkan `code`).
 */
class DpaTestTypesSeeder extends Seeder
{
    public function run(): void
    {
        $parameters = [
            // === TANAH (No. 1 - 29) ===
            ['sort_order' => 1, 'code' => 'T-01', 'category' => 'tanah', 'name' => 'Persiapan Contoh (Contoh siap analisis & penetapan kadar air) – Tanah', 'unit' => '%'],
            ['sort_order' => 2, 'code' => 'T-02', 'category' => 'tanah', 'name' => 'Tekstur 3 Fraksi (Pasir, debu, dan liat)', 'unit' => '%'],
            ['sort_order' => 3, 'code' => 'T-03', 'category' => 'tanah', 'name' => 'Bulk Densiti (BD)', 'unit' => 'g/cm³'],
            ['sort_order' => 4, 'code' => 'T-04', 'category' => 'tanah', 'name' => 'Partikel Densiti (PD)', 'unit' => 'g/cm³'],
            ['sort_order' => 5, 'code' => 'T-05', 'category' => 'tanah', 'name' => 'pH – H2O', 'unit' => 'pH'],
            ['sort_order' => 6, 'code' => 'T-06', 'category' => 'tanah', 'name' => 'pH KCl 1 M', 'unit' => 'pH'],
            ['sort_order' => 7, 'code' => 'T-07', 'category' => 'tanah', 'name' => 'Salinitas / EC (DHL)', 'unit' => 'mS/cm'],
            ['sort_order' => 8, 'code' => 'T-08', 'category' => 'tanah', 'name' => 'C-organik (Walky and Black)', 'unit' => '%'],
            ['sort_order' => 9, 'code' => 'T-09', 'category' => 'tanah', 'name' => 'C-organik (Muffle)', 'unit' => '%'],
            ['sort_order' => 10, 'code' => 'T-10', 'category' => 'tanah', 'name' => 'N – total', 'unit' => '%'],
            ['sort_order' => 11, 'code' => 'T-11', 'category' => 'tanah', 'name' => 'C/N (Kalkulasi)', 'unit' => null],
            ['sort_order' => 12, 'code' => 'T-12', 'category' => 'tanah', 'name' => 'P-tersedia (Bray 1)', 'unit' => 'ppm'],
            ['sort_order' => 13, 'code' => 'T-13', 'category' => 'tanah', 'name' => 'P-potensial/total (P2O5)', 'unit' => 'mg/100g'],
            ['sort_order' => 14, 'code' => 'T-14', 'category' => 'tanah', 'name' => 'K-potensial/total (K2O)', 'unit' => 'mg/100g'],
            ['sort_order' => 15, 'code' => 'T-15', 'category' => 'tanah', 'name' => 'Kapasitas Tukar Kation (KTK)', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 16, 'code' => 'T-16', 'category' => 'tanah', 'name' => 'Basa Tukar K-dd / Tersedia', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 17, 'code' => 'T-17', 'category' => 'tanah', 'name' => 'Basa Tukar Na-dd / Tersedia', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 18, 'code' => 'T-18', 'category' => 'tanah', 'name' => 'Basa Tukar Ca-dd / Tersedia', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 19, 'code' => 'T-19', 'category' => 'tanah', 'name' => 'Basa Tukar Mg-dd / Tersedia', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 20, 'code' => 'T-20', 'category' => 'tanah', 'name' => 'Kemasaman dapat tukar Al-dd', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 21, 'code' => 'T-21', 'category' => 'tanah', 'name' => 'Kemasaman dapat tukar H-dd', 'unit' => 'cmol(+)/kg'],
            ['sort_order' => 22, 'code' => 'T-22', 'category' => 'tanah', 'name' => 'Unsur Mikro Fe-dd / Tersedia', 'unit' => 'ppm'],
            ['sort_order' => 23, 'code' => 'T-23', 'category' => 'tanah', 'name' => 'Unsur Mikro Mn-dd / Tersedia', 'unit' => 'ppm'],
            ['sort_order' => 24, 'code' => 'T-24', 'category' => 'tanah', 'name' => 'Unsur Mikro Cu-dd / Tersedia', 'unit' => 'ppm'],
            ['sort_order' => 25, 'code' => 'T-25', 'category' => 'tanah', 'name' => 'Unsur Mikro Zn-dd / Tersedia', 'unit' => 'ppm'],
            ['sort_order' => 26, 'code' => 'T-26', 'category' => 'tanah', 'name' => 'Unsur Mikro SO4', 'unit' => 'ppm'],
            ['sort_order' => 27, 'code' => 'T-27', 'category' => 'tanah', 'name' => 'Kejenuhan Basa (Kalkulasi)', 'unit' => '%'],
            ['sort_order' => 28, 'code' => 'T-28', 'category' => 'tanah', 'name' => 'Kejenuhan Al (Kalkulasi)', 'unit' => '%'],
            ['sort_order' => 29, 'code' => 'T-29', 'category' => 'tanah', 'name' => 'Pirit', 'unit' => '%'],

            // === AIR (No. 30 - 44) ===
            ['sort_order' => 30, 'code' => 'A-30', 'category' => 'air', 'name' => 'pH', 'unit' => 'pH'],
            ['sort_order' => 31, 'code' => 'A-31', 'category' => 'air', 'name' => 'DHL', 'unit' => 'mS/cm'],
            ['sort_order' => 32, 'code' => 'A-32', 'category' => 'air', 'name' => 'Pengukuran K', 'unit' => 'ppm'],
            ['sort_order' => 33, 'code' => 'A-33', 'category' => 'air', 'name' => 'Pengukuran Na', 'unit' => 'ppm'],
            ['sort_order' => 34, 'code' => 'A-34', 'category' => 'air', 'name' => 'Pengukuran Fe', 'unit' => 'ppm'],
            ['sort_order' => 35, 'code' => 'A-35', 'category' => 'air', 'name' => 'Pengukuran Mn', 'unit' => 'ppm'],
            ['sort_order' => 36, 'code' => 'A-36', 'category' => 'air', 'name' => 'Pengukuran Cu', 'unit' => 'ppm'],
            ['sort_order' => 37, 'code' => 'A-37', 'category' => 'air', 'name' => 'Pengukuran Zn', 'unit' => 'ppm'],
            ['sort_order' => 38, 'code' => 'A-38', 'category' => 'air', 'name' => 'Pengukuran Ca', 'unit' => 'ppm'],
            ['sort_order' => 39, 'code' => 'A-39', 'category' => 'air', 'name' => 'Pengukuran Mg', 'unit' => 'ppm'],
            ['sort_order' => 40, 'code' => 'A-40', 'category' => 'air', 'name' => 'Pengukuran PO4', 'unit' => 'ppm'],
            ['sort_order' => 41, 'code' => 'A-41', 'category' => 'air', 'name' => 'Pengukuran SO4', 'unit' => 'ppm'],
            ['sort_order' => 42, 'code' => 'A-42', 'category' => 'air', 'name' => 'Pengukuran Al', 'unit' => 'ppm'],
            ['sort_order' => 43, 'code' => 'A-43', 'category' => 'air', 'name' => 'DOC', 'unit' => 'ppm'],
            ['sort_order' => 44, 'code' => 'A-44', 'category' => 'air', 'name' => 'TOC', 'unit' => 'ppm'],

            // === PUPUK ORGANIK & ANORGANIK (No. 45 - 58) ===
            ['sort_order' => 45, 'code' => 'P-45', 'category' => 'pupuk', 'name' => 'Persiapan Contoh (Contoh siap analisis & penetapan kadar air) – pupuk', 'unit' => '%'],
            ['sort_order' => 46, 'code' => 'P-46', 'category' => 'pupuk', 'name' => 'pH – H2O', 'unit' => 'pH'],
            ['sort_order' => 47, 'code' => 'P-47', 'category' => 'pupuk', 'name' => 'Pengukuran K Total (makro)', 'unit' => '%'],
            ['sort_order' => 48, 'code' => 'P-48', 'category' => 'pupuk', 'name' => 'Pengukuran Na Total', 'unit' => '%'],
            ['sort_order' => 49, 'code' => 'P-49', 'category' => 'pupuk', 'name' => 'Pengukuran Fe Total (makro)', 'unit' => 'ppm'],
            ['sort_order' => 50, 'code' => 'P-50', 'category' => 'pupuk', 'name' => 'Pengukuran Mn Total (mikro)', 'unit' => 'ppm'],
            ['sort_order' => 51, 'code' => 'P-51', 'category' => 'pupuk', 'name' => 'Pengukuran Cu Total (mikro)', 'unit' => 'ppm'],
            ['sort_order' => 52, 'code' => 'P-52', 'category' => 'pupuk', 'name' => 'Pengukuran Zn Total (mikro)', 'unit' => 'ppm'],
            ['sort_order' => 53, 'code' => 'P-53', 'category' => 'pupuk', 'name' => 'Pengukuran P Total (makro)', 'unit' => '%'],
            ['sort_order' => 54, 'code' => 'P-54', 'category' => 'pupuk', 'name' => 'Pengukuran S Total (makro)', 'unit' => '%'],
            ['sort_order' => 55, 'code' => 'P-55', 'category' => 'pupuk', 'name' => 'Pengukuran Ca Total (makro)', 'unit' => '%'],
            ['sort_order' => 56, 'code' => 'P-56', 'category' => 'pupuk', 'name' => 'Pengukuran Mg Total (makro)', 'unit' => '%'],
            ['sort_order' => 57, 'code' => 'P-57', 'category' => 'pupuk', 'name' => 'N-Total', 'unit' => '%'],
            ['sort_order' => 58, 'code' => 'P-58', 'category' => 'pupuk', 'name' => 'C-Organik (Muffle)', 'unit' => '%'],

            // === JARINGAN TANAMAN (No. 59 - 72) ===
            ['sort_order' => 59, 'code' => 'TN-59', 'category' => 'tanaman', 'name' => 'Persiapan Contoh (Contoh siap analisis & penetapan kadar air) – jaringan tanaman', 'unit' => '%'],
            ['sort_order' => 60, 'code' => 'TN-60', 'category' => 'tanaman', 'name' => 'Berat Kering', 'unit' => 'g'],
            ['sort_order' => 61, 'code' => 'TN-61', 'category' => 'tanaman', 'name' => 'Pengukuran P Total', 'unit' => '%'],
            ['sort_order' => 62, 'code' => 'TN-62', 'category' => 'tanaman', 'name' => 'Pengukuran K Total', 'unit' => '%'],
            ['sort_order' => 63, 'code' => 'TN-63', 'category' => 'tanaman', 'name' => 'Pengukuran Na Total', 'unit' => '%'],
            ['sort_order' => 64, 'code' => 'TN-64', 'category' => 'tanaman', 'name' => 'Pengukuran Fe Total', 'unit' => 'ppm'],
            ['sort_order' => 65, 'code' => 'TN-65', 'category' => 'tanaman', 'name' => 'Pengukuran Mn Total', 'unit' => 'ppm'],
            ['sort_order' => 66, 'code' => 'TN-66', 'category' => 'tanaman', 'name' => 'Pengukuran Cu Total', 'unit' => 'ppm'],
            ['sort_order' => 67, 'code' => 'TN-67', 'category' => 'tanaman', 'name' => 'Pengukuran Zn Total', 'unit' => 'ppm'],
            ['sort_order' => 68, 'code' => 'TN-68', 'category' => 'tanaman', 'name' => 'Pengukuran S Total', 'unit' => '%'],
            ['sort_order' => 69, 'code' => 'TN-69', 'category' => 'tanaman', 'name' => 'Pengukuran Ca Total', 'unit' => '%'],
            ['sort_order' => 70, 'code' => 'TN-70', 'category' => 'tanaman', 'name' => 'Pengukuran Mg Total', 'unit' => '%'],
            ['sort_order' => 71, 'code' => 'TN-71', 'category' => 'tanaman', 'name' => 'N – total (Auto Analyzer)', 'unit' => '%'],
            ['sort_order' => 72, 'code' => 'TN-72', 'category' => 'tanaman', 'name' => 'C-organik (Muffle)', 'unit' => '%'],
        ];

        foreach ($parameters as $param) {
            TestType::updateOrCreate(
                ['code' => $param['code']],
                [
                    'category' => $param['category'],
                    'sort_order' => $param['sort_order'],
                    'name' => $param['name'],
                    'unit' => $param['unit'],
                    'is_active' => true,
                ]
            );
        }
    }
}
