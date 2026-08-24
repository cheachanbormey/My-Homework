# Quiz - Income & Expense Management (Eloquent ORM)

## Database Structure

### 1. categories (ប្រភេទនៃចំណូលចំណាយ)
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (auto increment) | Primary key |
| name | varchar | Category name |
| created_at | timestamp | Created time |
| updated_at | timestamp | Updated time |

### 2. incomes (ប្រភពចំណូល)
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (auto increment) | Primary key |
| category_id | foreign key | References categories.id |
| name | varchar | Income name |
| amount | double(12,2) | Income amount |
| status | boolean | 0=Inactive, 1=Active |
| created_at | timestamp | Created time |
| updated_at | timestamp | Updated time |

### 3. expenses (ប្រភពចំណាយ)
| Column | Type | Description |
|--------|------|-------------|
| id | bigint (auto increment) | Primary key |
| category_id | foreign key | References categories.id |
| name | varchar | Expense name |
| amount | double(12,2) | Expense amount |
| status | boolean | 0=Inactive, 1=Active |
| created_at | timestamp | Created time |
| updated_at | timestamp | Updated time |

---

## Project Files

### Migrations
```
database/migrations/2026_07_27_000001_create_incomes_table.php
database/migrations/2026_07_27_000002_create_expenses_table.php
```
> Note: categories table already existed from `2026_06_30_014512_create_categories_table.php`

### Models (Eloquent ORM with Relationships)
```
app/Models/Category.php    → hasMany(Income), hasMany(Expense)
app/Models/Income.php      → belongsTo(Category)
app/Models/Expense.php     → belongsTo(Category)
```

### Controllers
```
app/Http/Controllers/QuizController.php      → Dashboard (stats + recent data)
app/Http/Controllers/CategoryController.php  → CRUD operations
app/Http/Controllers/IncomeController.php    → CRUD operations
app/Http/Controllers/ExpenseController.php   → CRUD operations
```

### Views (AdminLTE Layout)
```
resources/views/quiz/layouts/master.blade.php   → AdminLTE master layout with sidebar
resources/views/quiz/dashboard.blade.php         → Dashboard with summary cards
resources/views/quiz/categories/index.blade.php  → Category list
resources/views/quiz/categories/create.blade.php → Create category form
resources/views/quiz/categories/edit.blade.php   → Edit category form
resources/views/quiz/incomes/index.blade.php     → Income list
resources/views/quiz/incomes/create.blade.php    → Create income form
resources/views/quiz/incomes/edit.blade.php      → Edit income form
resources/views/quiz/expenses/index.blade.php    → Expense list
resources/views/quiz/expenses/create.blade.php   → Create expense form
resources/views/quiz/expenses/edit.blade.php     → Edit expense form
```

### Seeder
```
database/seeders/QuizSeeder.php
```

---

## Routes

| Method | URI | Name | Controller@Method |
|--------|-----|------|-------------------|
| GET | /quiz | quiz.dashboard | QuizController@dashboard |
| GET | /quiz/categories | quiz.categories.index | CategoryController@index |
| GET | /quiz/categories/create | quiz.categories.create | CategoryController@create |
| POST | /quiz/categories | quiz.categories.store | CategoryController@store |
| GET | /quiz/categories/{category}/edit | quiz.categories.edit | CategoryController@edit |
| PUT | /quiz/categories/{category} | quiz.categories.update | CategoryController@update |
| DELETE | /quiz/categories/{category} | quiz.categories.destroy | CategoryController@destroy |
| GET | /quiz/incomes | quiz.incomes.index | IncomeController@index |
| GET | /quiz/incomes/create | quiz.incomes.create | IncomeController@create |
| POST | /quiz/incomes | quiz.incomes.store | IncomeController@store |
| GET | /quiz/incomes/{income}/edit | quiz.incomes.edit | IncomeController@edit |
| PUT | /quiz/incomes/{income} | quiz.incomes.update | IncomeController@update |
| DELETE | /quiz/incomes/{income} | quiz.incomes.destroy | IncomeController@destroy |
| GET | /quiz/expenses | quiz.expenses.index | ExpenseController@index |
| GET | /quiz/expenses/create | quiz.expenses.create | ExpenseController@create |
| POST | /quiz/expenses | quiz.expenses.store | ExpenseController@store |
| GET | /quiz/expenses/{expense}/edit | quiz.expenses.edit | ExpenseController@edit |
| PUT | /quiz/expenses/{expense} | quiz.expenses.update | ExpenseController@update |
| DELETE | /quiz/expenses/{expense} | quiz.expenses.destroy | ExpenseController@destroy |

---

## Project Features

1. **Dashboard** - Shows total categories, total income, total expense, balance, and recent records
2. **Categories CRUD** - Create, read, update, delete income/expense categories
3. **Incomes CRUD** - Create, read, update, delete income records with category relationship
4. **Expenses CRUD** - Create, read, update, delete expense records with category relationship
5. **AdminLTE Integration** - Professional admin panel UI with sidebar navigation
6. **Validation** - Server-side form validation on all create/update operations
7. **Pagination** - 10 items per page on all index views
8. **Seeded Data** - 8 categories, 5 incomes, 8 expenses for testing

---

## How to Run

```bash
php artisan migrate:fresh --seed    # Reset database and seed data
php artisan serve                   # Start dev server
# Visit http://localhost:8000/quiz
```

---

## Eloquent Relationships Used

```php
// Category Model
Category::withCount(['incomes', 'expenses'])  // Count related records

// Income / Expense Model
Income::with('category')    // Eager load category
$income->category->name     // Access category name
```

## Eloquent Methods Used

| Method | Usage |
|--------|-------|
| `create()` | Insert new record |
| `findOrFail()` | Find record or fail |
| `update()` | Update existing record |
| `delete()` | Delete record |
| `with()` | Eager load relationships |
| `withCount()` | Count related records |
| `latest()` | Order by newest first |
| `paginate()` | Paginate results |
| `sum()` | Sum column values |
| `count()` | Count total records |
| `orderBy()` | Sort results |
| `limit()` | Limit results |

---

## Commands Used

### Step 1: Create Migration Files
```bash
php artisan make:migration create_incomes_table
php artisan make:migration create_expenses_table
```

### Step 2: Run Migrations
```bash
php artisan migrate:fresh
```

### Step 3: Create Models
```bash
php artisan make:model Category
php artisan make:model Income
php artisan make:model Expense
```

### Step 4: Create Controllers
```bash
php artisan make:controller QuizController
php artisan make:controller CategoryController
php artisan make:controller IncomeController
php artisan make:controller ExpenseController
```

### Step 5: Create Seeder
```bash
php artisan make:seeder QuizSeeder
```

### Step 6: Run Seeder
```bash
php artisan db:seed QuizSeeder
```

### Step 7: Verify Routes
```bash
php artisan route:list --path=quiz
```

### Step 8: Verify Data
```bash
php artisan tinker --execute="use App\Models\Category; use App\Models\Income; use App\Models\Expense; echo 'Categories: ' . Category::count() . ', Incomes: ' . Income::count() . ', Expenses: ' . Expense::count();"
```

### Step 9: Check PHP Syntax
```bash
php -l app/Http/Controllers/QuizController.php
php -l app/Http/Controllers/CategoryController.php
php -l app/Http/Controllers/IncomeController.php
php -l app/Http/Controllers/ExpenseController.php
php -l app/Models/Category.php
php -l app/Models/Income.php
php -l app/Models/Expense.php
php -l routes/web.php
```

### Step 10: Run the Server
```bash
php artisan serve
```

### All-in-One Command (Fresh Start)
```bash
php artisan migrate:fresh --seed && php artisan serve
```
