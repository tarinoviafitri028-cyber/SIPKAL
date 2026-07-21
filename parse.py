import re

# Read the raw text file
with open('Data_Kapal_Lengkap_output.txt', 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Skip header (lines 0-2: empty, header, separator)
data_lines = lines[3:]

kapals = []
seen_names = set()

for line in data_lines:
    line = line.strip()
    if not line or not line.startswith('|'):
        continue
    
    # Split by |
    parts = [p.strip() for p in line.split('|')]
    # parts[0] is empty (before first |), parts[1..9] are the columns
    if len(parts) < 10:
        continue
    
    nama = parts[1].strip()
    if not nama or nama == '-':
        continue
    
    # Normalize name to detect duplicates
    name_key = nama.upper().replace(' ', '')
    if name_key in seen_names:
        continue
    seen_names.add(name_key)
    
    jenis = parts[2].strip() if parts[2].strip() != '-' else 'null'
    callsign = parts[3].strip() if parts[3].strip() and parts[3].strip() != '-' else 'null'
    mmsi = parts[4].strip() if parts[4].strip() and parts[4].strip() != '-' else 'null'
    flag = parts[5].strip() if parts[5].strip() and parts[5].strip() != '-' else 'null'
    
    gt_raw = parts[6].strip()
    if gt_raw and gt_raw != '-' and gt_raw.replace('.', '', 1).replace(',', '', 1).isdigit():
        gt_raw = gt_raw.replace(',', '')
        if '.' in gt_raw:
            gt = float(gt_raw)
        else:
            gt = int(gt_raw)
    else:
        gt = 'null'
    
    pj_raw = parts[7].strip()
    if pj_raw and pj_raw != '-' and pj_raw.replace('.', '', 1).replace(',', '', 1).replace(' ', '').isdigit():
        pj_raw = pj_raw.replace(',', '')
        if '.' in pj_raw:
            panjang = float(pj_raw)
        else:
            panjang = int(pj_raw)
    else:
        panjang = 'null'
    
    lb_raw = parts[8].strip()
    if lb_raw and lb_raw != '-' and lb_raw.replace('.', '', 1).replace(',', '', 1).replace(' ', '').isdigit():
        lb_raw = lb_raw.replace(',', '')
        if '.' in lb_raw:
            lebar = float(lb_raw)
        else:
            lebar = int(lb_raw)
    else:
        lebar = 'null'
    
    agen = parts[9].strip() if parts[9].strip() and parts[9].strip() != '-' else 'null'
    
    # Escape single quotes
    nama_esc = nama.replace("'", "\\'")
    
    def fmt(key, val):
        if val == 'null':
            return f"'{key}' => null"
        elif isinstance(val, str):
            return f"'{key}' => '{val}'"
        else:
            return f"'{key}' => {val}"
    
    items = [
        fmt('nama_kapal', nama_esc),
        fmt('jenis_kapal', jenis),
        fmt('callsign', callsign),
        fmt('mmsi', mmsi),
        fmt('flag', flag),
        fmt('gt', gt),
        fmt('panjang', panjang),
        fmt('lebar', lebar),
        fmt('agen', agen),
    ]
    
    kapals.append("            [" + ", ".join(items) + "],")

# Generate seeder file
seeder = '''<?php

namespace Database\Seeders;

use App\Models\Kapal;
use Illuminate\Database\Seeder;

class KapalSeeder extends Seeder
{
    public function run(): void
    {
        $kapals = [
''' + '\n'.join(kapals) + '''
        ];

        foreach ($kapals as $kapal) {
            Kapal::updateOrCreate(
                ['nama_kapal' => $kapal['nama_kapal']],
                $kapal
            );
        }
    }
}
'''

with open('database/seeders/KapalSeeder.php', 'w', encoding='utf-8') as f:
    f.write(seeder)

print(f"Total ships parsed: {len(kapals)}")