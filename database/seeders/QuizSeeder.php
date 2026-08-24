<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Salary'],
            ['name' => 'Business'],
            ['name' => 'Freelance'],
            ['name' => 'Food'],
            ['name' => 'Transport'],
            ['name' => 'Shopping'],
            ['name' => 'Bills'],
            ['name' => 'Entertainment'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $incomes = [
            ['category_id' => 1, 'name' => 'Monthly Salary', 'amount' => 1500, 'status' => true],
            ['category_id' => 1, 'name' => 'Bonus', 'amount' => 300, 'status' => true],
            ['category_id' => 2, 'name' => 'Online Store Sales', 'amount' => 800, 'status' => true],
            ['category_id' => 3, 'name' => 'Web Development', 'amount' => 500, 'status' => true],
            ['category_id' => 3, 'name' => 'Logo Design', 'amount' => 150, 'status' => false],
        ];

        foreach ($incomes as $income) {
            Income::create($income);
        }

        $expenses = [
            ['category_id' => 4, 'name' => 'Lunch at Restaurant', 'amount' => 15, 'status' => true],
            ['category_id' => 4, 'name' => 'Groceries', 'amount' => 50, 'status' => true],
            ['category_id' => 5, 'name' => 'Gas', 'amount' => 40, 'status' => true],
            ['category_id' => 5, 'name' => 'Taxi', 'amount' => 10, 'status' => false],
            ['category_id' => 6, 'name' => 'Clothes', 'amount' => 120, 'status' => true],
            ['category_id' => 7, 'name' => 'Electricity Bill', 'amount' => 60, 'status' => true],
            ['category_id' => 7, 'name' => 'Internet Bill', 'amount' => 35, 'status' => true],
            ['category_id' => 8, 'name' => 'Movie Tickets', 'amount' => 25, 'status' => true],
        ];

        foreach ($expenses as $expense) {
            Expense::create($expense);
        }
    }
}
