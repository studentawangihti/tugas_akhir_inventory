<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-02-05 00:26:17 --> Query error: Unknown column 'tgl_beli_lengkap' in 'order clause' - Invalid query: 
            SELECT 
                a.asset_id,
                a.asset_kd,
                a.asset_nm,
                a.asset_kondisi,
                a.active_st,
                a.asset_ket,
                k.kategori_nm,
                
                -- Ambil Alamat (Atribut Kustom)
                v_alamat.value_isi as alamat,

                -- Ambil Tanggal Pendirian/Beli
                -- Prioritas: Atribut Kustom -> Tahun Beli di Master -> Default '-'
                COALESCE(v_tgl.value_isi, CONCAT(a.asset_thn_beli, '-01-01'), '-') as tgl_pendirian

            FROM mst_asset a
            
            -- Filter Kategori 'GG' (Gedung)
            JOIN mst_kategori k ON a.kategori_id = k.kategori_id 
                 AND k.kategori_kd = 'GG'
            
            -- JOIN Atribut Alamat
            LEFT JOIN mst_kategori_atribut attr_alamat ON attr_alamat.kategori_id = a.kategori_id AND attr_alamat.atribut_label LIKE '%Alamat%'
            LEFT JOIN dat_asset_value v_alamat ON v_alamat.asset_id = a.asset_id AND v_alamat.atribut_id = attr_alamat.atribut_id

            -- JOIN Atribut Tanggal
            LEFT JOIN mst_kategori_atribut attr_tgl ON attr_tgl.kategori_id = a.kategori_id AND (attr_tgl.atribut_label LIKE '%Tanggal%' OR attr_tgl.atribut_label LIKE '%Tgl%')
            LEFT JOIN dat_asset_value v_tgl ON v_tgl.asset_id = a.asset_id AND v_tgl.atribut_id = attr_tgl.atribut_id
         WHERE 1 = 1  AND a.deleted_st='0' AND (LOWER(a.asset_kd) LIKE '%%' OR LOWER(a.asset_nm) LIKE '%%' OR LOWER(v_alamat.value_isi) LIKE '%%')  ORDER BY tgl_beli_lengkap asc LIMIT 500 OFFSET 0
ERROR - 2026-02-05 00:26:20 --> Query error: Unknown column 'tgl_beli_lengkap' in 'order clause' - Invalid query: 
            SELECT 
                a.asset_id,
                a.asset_kd,
                a.asset_nm,
                a.asset_kondisi,
                a.active_st,
                a.asset_ket,
                k.kategori_nm,
                
                -- Ambil Alamat (Atribut Kustom)
                v_alamat.value_isi as alamat,

                -- Ambil Tanggal Pendirian/Beli
                -- Prioritas: Atribut Kustom -> Tahun Beli di Master -> Default '-'
                COALESCE(v_tgl.value_isi, CONCAT(a.asset_thn_beli, '-01-01'), '-') as tgl_pendirian

            FROM mst_asset a
            
            -- Filter Kategori 'GG' (Gedung)
            JOIN mst_kategori k ON a.kategori_id = k.kategori_id 
                 AND k.kategori_kd = 'GG'
            
            -- JOIN Atribut Alamat
            LEFT JOIN mst_kategori_atribut attr_alamat ON attr_alamat.kategori_id = a.kategori_id AND attr_alamat.atribut_label LIKE '%Alamat%'
            LEFT JOIN dat_asset_value v_alamat ON v_alamat.asset_id = a.asset_id AND v_alamat.atribut_id = attr_alamat.atribut_id

            -- JOIN Atribut Tanggal
            LEFT JOIN mst_kategori_atribut attr_tgl ON attr_tgl.kategori_id = a.kategori_id AND (attr_tgl.atribut_label LIKE '%Tanggal%' OR attr_tgl.atribut_label LIKE '%Tgl%')
            LEFT JOIN dat_asset_value v_tgl ON v_tgl.asset_id = a.asset_id AND v_tgl.atribut_id = attr_tgl.atribut_id
         WHERE 1 = 1  AND a.deleted_st='0' AND (LOWER(a.asset_kd) LIKE '%%' OR LOWER(a.asset_nm) LIKE '%%' OR LOWER(v_alamat.value_isi) LIKE '%%')  ORDER BY tgl_beli_lengkap desc LIMIT 500 OFFSET 0
ERROR - 2026-02-05 14:33:06 --> Severity: Notice --> Undefined variable: list_kondisi C:\laragon\www\tmfw-main\application\modules\aset\views\manajemen_aset\form_modal.php 71
ERROR - 2026-02-05 14:33:06 --> Severity: Warning --> Invalid argument supplied for foreach() C:\laragon\www\tmfw-main\application\modules\aset\views\manajemen_aset\form_modal.php 71
ERROR - 2026-02-05 19:45:29 --> Query error: Unknown column 'updated_at' in 'field list' - Invalid query: UPDATE `trx_mutasi` SET `deleted_st` = 1, `updated_at` = '2026-02-05 19:45:29', `updated_by` = 'PEGAWAI TESTER'
WHERE `mutasi_id` = '2'
