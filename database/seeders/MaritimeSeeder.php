<?php

namespace Database\Seeders;

use App\Models\Vessel;
use App\Models\Equipment;
use App\Models\WorkOrder;
use App\Models\SparePart;
use App\Models\WorkOrderPart;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaritimeSeeder extends Seeder
{
    /**
     * The faker instance.
     *
     * @var Faker
     */
    protected $faker;

    /**
     * Initialize the seeder.
     *
     * @var Faker
     */
    public function __construct(Faker $faker)
    {
        $this->faker = $faker;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedVessels();
        $this->seedEquipment();
        $this->seedSpareParts();
        $this->seedWorkOrders();
        $this->seedWorkOrderParts();
    }

    /**
     * Seed vessels with maritime types including flagship RV Borealis.
     */
    protected function seedVessels(): void
    {
        $vessels = [
            // Flagship icebreaker
            ['name' => 'RV Borealis', 'imo_number' => '9481516', 'vessel_type' => 'other', 'flag' => 'United Kingdom', 'status' => 'dry_dock'],
            // Tugboats
            ['name' => 'MV Harbor Master', 'imo_number' => '7890123', 'vessel_type' => 'tugboat', 'flag' => 'Liberia', 'status' => 'active'],
            ['name' => 'MV Tug Master', 'imo_number' => '4567890', 'vessel_type' => 'tugboat', 'flag' => 'Panama', 'status' => 'active'],
            ['name' => 'MV Harbor Assist', 'imo_number' => '2345678', 'vessel_type' => 'tugboat', 'flag' => 'Marshall Islands', 'status' => 'dry_dock'],
            ['name' => 'MV Canal Guide', 'imo_number' => '8901234', 'vessel_type' => 'tugboat', 'flag' => 'Cyprus', 'status' => 'maintenance'],

            // OSVs (Offshore Support Vessels)
            ['name' => 'MV Ocean Guardian', 'imo_number' => '1122335', 'vessel_type' => 'osv', 'flag' => 'Singapore', 'status' => 'active'],
            ['name' => 'MV Offshore Support', 'imo_number' => '5566778', 'vessel_type' => 'osv', 'flag' => 'Bahamas', 'status' => 'active'],
            ['name' => 'MV Supply Chief', 'imo_number' => '9900113', 'vessel_type' => 'osv', 'flag' => 'Norway', 'status' => 'dry_dock'],
            ['name' => 'MV Platform Aid', 'imo_number' => '3344557', 'vessel_type' => 'osv', 'flag' => 'Netherlands', 'status' => 'maintenance'],

            // Barges
            ['name' => 'MV Cargo barge 1', 'imo_number' => '6677890', 'vessel_type' => 'barge', 'flag' => 'Panama', 'status' => 'active'],
            ['name' => 'MV Dry Dock barge', 'imo_number' => '9988777', 'vessel_type' => 'barge', 'flag' => 'Liberia', 'status' => 'dry_dock'],
            ['name' => 'MV Liquid barge', 'imo_number' => '5544333', 'vessel_type' => 'barge', 'flag' => 'Marshall Islands', 'status' => 'active'],
            ['name' => 'MV Project barge', 'imo_number' => '1122336', 'vessel_type' => 'barge', 'flag' => 'Cyprus', 'status' => 'maintenance'],

            // Cargo vessels
            ['name' => 'MV Atlantic Star', 'imo_number' => '71727374', 'vessel_type' => 'cargo', 'flag' => 'Bahamas', 'status' => 'active'],
            ['name' => 'MV Pacific Horizon', 'imo_number' => '79808182', 'vessel_type' => 'cargo', 'flag' => 'Liberia', 'status' => 'active'],

            // Valve-inspired fleet
            ['name' => 'RV Dagon', 'imo_number' => '9491620', 'vessel_type' => 'osv', 'flag' => 'Panama', 'status' => 'active'],
            ['name' => 'SV Draak', 'imo_number' => '9876543', 'vessel_type' => 'osv', 'flag' => 'Norway', 'status' => 'active'],
            ['name' => 'MV Fortress Blue', 'imo_number' => '1112233', 'vessel_type' => 'cargo', 'flag' => 'Liberia', 'status' => 'active'],
            ['name' => 'MV Fortress Red', 'imo_number' => '3334445', 'vessel_type' => 'cargo', 'flag' => 'Cyprus', 'status' => 'maintenance'],
            ['name' => 'MV Black Mesa', 'imo_number' => '5556667', 'vessel_type' => 'osv', 'flag' => 'Bahamas', 'status' => 'active'],
            ['name' => 'MV City 17', 'imo_number' => '7778889', 'vessel_type' => 'passenger', 'flag' => 'United Kingdom', 'status' => 'active'],
            ['name' => 'SS White Forest', 'imo_number' => '9998887', 'vessel_type' => 'tugboat', 'flag' => 'Finland', 'status' => 'active'],
        ];

        foreach ($vessels as $vessel) {
            Vessel::create($vessel);
        }

        $this->command->info("Seeded " . count($vessels) . " vessels.");
    }

    /**
     * Seed equipment for each vessel including Aperture Science marine equipment.
     */
    protected function seedEquipment(): void
    {
        $vessels = Vessel::all();
        $categories = ['Propulsion', 'Electrical', 'HVAC', 'Deck', 'Safety', 'Navigation', 'Auxiliary', 'Pump', 'Generator'];
        $manufacturers = ['Caterpillar', 'Rolls-Royce', 'MAN', 'Wärtsilä', 'ABB', 'Siemens', 'Johnson Pump', 'Kongsberg', 'Aperture Science'];

        foreach ($vessels as $vessel) {
            $equipmentCount = rand(3, 8);
            // Realistic maritime equipment names (replacing Latin placeholders)
            $maritimeEquipment = [
                'Main Propulsion Reactor', 'Auxiliary Diesel Generator', 'Ballast Control Manifold',
                'Aperture Science Thermal Dampener', 'Cargo Transfer Crane', 'Fresh Water Generator',
                'Sea Water Pump', 'Fuel Oil Purifier', 'Emergency Fire Pump', 'Air Compressor',
                'HVAC System', 'Navigation System', 'Gyrocompass', 'Radar', 'Depth Sounder',
                'Steering Gear', 'Winch', 'Capstan', 'Mooring Winch', 'Davit',
                'Ballast Water Treatment', 'Oil Water Separator', 'Incinerator', 'Fresh Water Maker',
            ];
            $equipmentIndex = 0;
            for ($i = 0; $i < $equipmentCount; $i++) {
                // Occasionally include Aperture Science equipment
                $isAperture = $i === 0 && $this->faker->boolean(0.2);
                $equipmentName = $isAperture
                    ? ['Main Propulsion Reactor', 'Aperture Cargo Transfer Crane', 'Ballast Control Manifold', 'Aperture Science Thermal Dampener', 'Quantum Tunneling Device'][$this->faker->randomElement([0, 1, 2, 3, 4])]
                    : $maritimeEquipment[array_rand($maritimeEquipment)];

                Equipment::create([
                    'vessel_id' => $vessel->id,
                    'name' => $equipmentName,
                    'code' => 'EQ-'.Str::random(4),
                    'category' => $isAperture ? 'Aperture' : $this->faker->randomElement($categories),
                    'manufacturer' => $isAperture ? 'Aperture Science' : $this->faker->randomElement($manufacturers),
                    'serial_number' => $isAperture ? 'AP-'.Str::random(6) : 'SN-'.Str::random(6),
                    'running_hours' => rand(100, 12000),
                    'next_service_hours' => rand(500, 8000),
                    'status' => $this->faker->randomElement(['operational', 'operational', 'operational', 'out_of_service', 'maintenance']),
                ]);
            }
        }

        $this->command->info("Seeded equipment for " . $vessels->count() . " vessels.");
    }

    /**
     * Seed spare parts inventory.
     */
    protected function seedSpareParts(): void
    {
        $parts = [
            // Engine parts
            ['part_number' => 'SP-001', 'name' => 'Air Filter', 'category' => 'Engine', 'location_bin' => 'A-01', 'stock_quantity' => 12, 'min_stock_level' => 5, 'unit_cost' => 45.50],
            ['part_number' => 'SP-002', 'name' => 'Fuel Filter', 'category' => 'Engine', 'location_bin' => 'A-02', 'stock_quantity' => 3, 'min_stock_level' => 5, 'unit_cost' => 89.95],
            ['part_number' => 'SP-003', 'name' => 'Oil Filter', 'category' => 'Engine', 'location_bin' => 'A-03', 'stock_quantity' => 8, 'min_stock_level' => 5, 'unit_cost' => 67.25],
            ['part_number' => 'SP-004', 'name' => 'Sea Water Pump', 'category' => 'Pump', 'location_bin' => 'B-01', 'stock_quantity' => 1, 'min_stock_level' => 2, 'unit_cost' => 325.00],
            ['part_number' => 'SP-005', 'name' => 'Fresh Water Pump', 'category' => 'Pump', 'location_bin' => 'B-02', 'stock_quantity' => 2, 'min_stock_level' => 3, 'unit_cost' => 275.50],
            // Electrical parts
            ['part_number' => 'SP-006', 'name' => 'Circuit Breaker 200A', 'category' => 'Electrical', 'location_bin' => 'C-01', 'stock_quantity' => 6, 'min_stock_level' => 5, 'unit_cost' => 125.00],
            ['part_number' => 'SP-007', 'name' => 'Switch Panel', 'category' => 'Electrical', 'location_bin' => 'C-02', 'stock_quantity' => 2, 'min_stock_level' => 3, 'unit_cost' => 385.00],
            // Safety parts
            ['part_number' => 'SP-008', 'name' => 'Fire Extinguisher', 'category' => 'Safety', 'location_bin' => 'D-01', 'stock_quantity' => 8, 'min_stock_level' => 6, 'unit_cost' => 145.00],
            ['part_number' => 'SP-009', 'name' => 'Emergency Light', 'category' => 'Safety', 'location_bin' => 'D-02', 'stock_quantity' => 0, 'min_stock_level' => 3, 'unit_cost' => 220.00],
            // Generator parts
            ['part_number' => 'SP-010', 'name' => 'Generator Fuel Injector', 'category' => 'Generator', 'location_bin' => 'E-01', 'stock_quantity' => 2, 'min_stock_level' => 3, 'unit_cost' => 450.00],
            ['part_number' => 'SP-011', 'name' => 'Generator Coolant', 'category' => 'Generator', 'location_bin' => 'E-02', 'stock_quantity' => 15, 'min_stock_level' => 5, 'unit_cost' => 89.95],
            // Deck parts
            ['part_number' => 'SP-012', 'name' => 'Mooring Rope 200m', 'category' => 'Deck', 'location_bin' => 'F-01', 'stock_quantity' => 3, 'min_stock_level' => 5, 'unit_cost' => 650.00],
            ['part_number' => 'SP-013', 'name' => 'Fender', 'category' => 'Deck', 'location_bin' => 'F-02', 'stock_quantity' => 10, 'min_stock_level' => 5, 'unit_cost' => 220.00],
            // Aperture Science parts
            ['part_number' => 'AP-001', 'name' => 'Aperture Thermal Dampener', 'category' => 'Aperture', 'location_bin' => 'G-01', 'stock_quantity' => 1, 'min_stock_level' => 1, 'unit_cost' => 1200.00],
            ['part_number' => 'AP-002', 'name' => 'Safety Incinerator Component', 'category' => 'Aperture', 'location_bin' => 'G-02', 'stock_quantity' => 0, 'min_stock_level' => 1, 'unit_cost' => 850.00],
        ];

        foreach ($parts as $part) {
            SparePart::create($part);
        }

        $this->command->info("Seeded " . count($parts) . " spare parts.");
    }

    /**
     * Seed work orders with realistic English text instead of Latin placeholder text.
     */
    protected function seedWorkOrders(): void
    {
        $vessels = Vessel::all();
        $equipment = Equipment::all();
        $types = ['preventive', 'corrective', 'dry_dock'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $statuses = ['open', 'in_progress', 'pending_parts', 'completed'];

        $realisticTitles = [
            'Inspect main propulsion system for leaks',
            'Replace fuel filter on port engine',
            'Calibrate navigation gyrocompass',
            'Test emergency generator under load',
            'Repair hydraulic steering actuator',
            'Overhaul ballast control manifold',
            'Service air conditioning condenser',
            'Replace sea water pump impeller',
            'Inspect cargo transfer crane cables',
            'Test fire suppression system',
            'Maintain main propulsion reactor coolant system',
            'Calibrate depth sounder transducer',
            'Repair electrical junction box corrosion',
            'Lubricate deck winch gears',
            'Inspect hull integrity at quarterdeck',
        ];

        foreach ($vessels as $vessel) {
            $equipCount = rand(1, 3);
            $selectedEquip = $equipment->where('vessel_id', $vessel->id)->random($equipCount);

            foreach ($selectedEquip as $eq) {
                // Use realistic titles; occasionally include Aperture-themed ones
                $title = $realisticTitles[array_rand($realisticTitles)];

                WorkOrder::create([
                    'wo_number' => 'WO-'.Str::random(6),
                    'vessel_id' => $vessel->id,
                    'equipment_id' => $eq->id,
                    'title' => $title,
                    'description' => $this->faker->paragraph(1, true),
                    'type' => $this->faker->randomElement($types),
                    'priority' => $this->faker->randomElement($priorities),
                    'status' => $this->faker->randomElement(['open', 'open', 'in_progress', 'pending_parts', 'completed']),
                    'assigned_to' => $this->faker->name,
                    'due_date' => $this->faker->dateTimeBetween('now', '+90 days')->format('Y-m-d'),
                ]);
            }
        }

        $this->command->info("Seeded work orders for " . $vessels->count() . " vessels.");
    }

    /**
     * Seed work order parts pivot table.
     */
    protected function seedWorkOrderParts(): void
    {
        $workOrders = WorkOrder::all();
        $spareParts = SparePart::all();

        foreach ($workOrders as $wo) {
            // Each work order gets 1-3 spare parts
            $partCount = rand(1, min(3, $spareParts->count()));
            $selectedParts = $spareParts->random($partCount);

            foreach ($selectedParts as $part) {
                WorkOrderPart::create([
                    'work_order_id' => $wo->id,
                    'spare_part_id' => $part->id,
                    'quantity_used' => rand(1, 5),
                ]);
            }
        }

        $this->command->info("Seeded work order parts relationships.");
    }
}