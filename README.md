# Super Speciosa Technical Assessment

This repository contains the technical assessment of Luis Alejandro Madrigal Mendoza

Scenario
Super Organics is building a B2B lead CRM for wholesale partners.
A basic system was started but it does not scale well and has bugs.
Your task is to:

1. Identify problems
2. Improve the architecture
3. Implement one key feature

---

## Part 1 — Debug & Review

Below is a simplified controller currently used in production.

```php
class LeadController extends Controller
{
   public function index()
   {
       $leads = DB::table('leads')->get();

       foreach ($leads as $lead) {
           $lead->user = DB::table('users')
               ->where('id', $lead->assigned_user_id)
               ->first();
       }

       return response()->json($leads);
   }
}
```

Questions
Answer the following:

1. What performance problem exists in this code?
   The performance of the query decreases as the size of the results increases because within each iteration of the foreach loop it queries the users table again to assign it to $lead.

2. How would you fix it in Laravel?
   It could be done in two ways: the first is through Eloquent by defining the HasOne relationship in the Lead and the BelongsTo relationship in the User; the second way, which could also work, is by querying the leads table directly and joining to users using DB::table join and select.

3. If the table grows to 1M leads, what database changes would you consider?
   Define the correct indexes and only the necessary ones, and perform proper normalization of the tables involved, maybe use chunking.

---

## Part 2 — Data Modeling (15 minutes)

We want to add a feature:
Sales reps should be able to add notes to a lead.
Example:
Lead: Green Earth Market

Notes:

- Called buyer, interested in organic line
- Wants wholesale pricing sheet
  Task
  Design the database schema for this feature.
  Provide:
  Table structure, Indexes, Laravel migration

Example format:  
lead_notes

---

id  
lead_id  
user_id  
note  
created_at

Table structure
Field | Type | Description

id | BIGINT UNSIGNED (PK, AUTO_INCREMENT) | Unique identifier for the note  
lead_id | BIGINT UNSIGNED (FK) | Reference to the associated lead  
user_id | BIGINT UNSIGNED (FK) | Reference to the user (sales rep) who created the note  
note | TEXT | Content of the note  
created_at | TIMESTAMP | Timestamp when the note was created  
updated_at | TIMESTAMP | Timestamp when the note was last updated

Indexes
Id: primary key  
lead_id: foreign key of leads table  
user_id: foreign key of users table

Laravel migration

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('note');
            $table->timestamps();

            $table->index('lead_id');
            $table->index('user_id');
            $table->index(['lead_id', 'created_at', 'id'], 'idx_lead_notes_lead_created_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_notes');
    }
};
```

Also answer:  
How would you query the latest note for each lead efficiently?  
In the Lead model, I would implement the following method

```php
public function latestNote()
{
return $this->hasOne(LeadNote::class)->latestOfMany();
}
```

and call it like this

```php
$latest= $lead->latestNote;
```

---

## Part 3 — Feature Implementation

Spin up a laravel application for this and include it in your submission.
Implement an API endpoint:
POST /api/leads/{lead}/notes
Example request:
{
"note": "Buyer wants to review wholesale pricing."
}  
Requirements:  
● Save the note  
● Associate with logged-in user  
● Return the created note

Expected pieces:  
● Model  
● Migration  
● Controller method  
● Validation

You do not need to build authentication.
Assume Auth::user() exists.

My reasoning for Feature Implementation

1. I decided to implement it using SQLite as the database.
2. I created the project.
3. The users model and table were created automatically.
4. I created the model and migration for Lead.
5. I created the model and migration for LeadNote.
6. I ran the migrations.
7. I created the controller.
8. I added the route to routes/api.php.
9. I configured app/bootstrap/app.php to recognize the API routes.
10. I created and ran seeders for one user and one lead.
11. I ran tests from Postman and corrected some details until it worked.
12. I created my public repository on GitHub.
13. I uploaded the project.

In the project you can find the database with the records and in the root of the project i attach an screenshot of my postman test.

## Part 4 — Engineering Thinking

Answer briefly:
If this CRM grows to 50 sales reps and 500k leads, what would you improve next?  
I believe that with that volume of representatives and leads, the first priority is ensuring a stable infrastructure with the capacity to support growth.
Daily backups are also essential.
Next, I would optimize the most frequently used queries to guarantee the highest possible performance by reviewing the relationships between tables, primary and foreign keys to prevent lag or application crashes.

With a volume of 10,000 leads per sales representative, some kind of dashboard would be needed to give the user an overview of the status of their leads, including any delays and conversion statistics.

Where could AI automation help this CRM?  
An AI automation for the CRM could be implemented to help categorize and segment the lead as soon as it arrives in the CRM. By doing this, it could suggest the best way to approach this lead according to the conversion history of leads in the same segment. This includes generating finely personalized texts, proposals, and quotes that wouldn't take much time to create and would free up time for the salesperson to dedicate more time to leads that have advanced in the sales process and require personalized attention.
