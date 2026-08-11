<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name'=>'Flow Start', 'slug'=>'flow-start', 'description'=>'Simple payroll essentials for small teams.', 'price'=>40000, 'employee_limit'=>10, 'user_limit'=>2, 'sort_order'=>1],
            ['name'=>'Flow Core', 'slug'=>'flow-core', 'description'=>'Complete payroll and attendance for established teams.', 'price'=>90000, 'employee_limit'=>50, 'user_limit'=>5, 'sort_order'=>2],
            ['name'=>'Flow Scale', 'slug'=>'flow-scale', 'description'=>'More capacity, automation and reporting for growing organizations.', 'price'=>160000, 'employee_limit'=>200, 'user_limit'=>15, 'sort_order'=>3],
            ['name'=>'Flow Custom', 'slug'=>'flow-custom', 'description'=>'Tailored limits, integrations and support.', 'price'=>null, 'employee_limit'=>null, 'user_limit'=>null, 'sort_order'=>4],
        ];
        foreach ($plans as $plan) SubscriptionPlan::updateOrCreate(['slug'=>$plan['slug']], $plan + ['is_active'=>true]);
    }
}
