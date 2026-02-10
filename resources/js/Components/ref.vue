// database and migrations
database/migrations/xxxx_xx_xx_create_books_table.php
public function up(): void
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('author');
        $table->string('isbn')->unique(); // The "fingerprint" we discussed!
        $table->boolean('is_borrowed')->default(false);
        $table->timestamps();
    });
}

//Model
 app/Models/Book.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    protected $fillable = ['title', 'author', 'isbn', 'is_borrowed'];

}


//Controller
 app/Http/Controllers/BookController.php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller {
   public function index() {
    return Inertia::render('Dashboard', [
        'books' => Book::all()
    ]);
}

public function store(Request $request) {
    $data = $request->validate([
        'title' => 'required',
        'author' => 'required',
        'isbn' => 'required|unique:books',
    ]);
    Book::create($data);
    return redirect()->back();
}

}


Dashboard.vue
<script setup>
import { usePage } from '@inertiajs/vue3';
const user = usePage().props.auth.user;
</script>

<template>
    <div>
        <h1>Welcome, {{ user.name }}</h1>
        <p>Email: {{ user.email }}</p>
    </div>
</template>


<!-- resources/js/Pages/Dashboard.vue -->
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';

// 1. Get the logged-in user data
const user = usePage().props.auth.user;

// 2. Receive the books from the Controller
const props = defineProps({
    books: Array
});

// 3. Form logic for adding a new book
const form = useForm({
    title: '',
    author: '',
    isbn: '',
});

const submit = () => {
    form.post(route('books.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Library Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Library System</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Display User Name and Email -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900">User Information</h3>
                    <p class="mt-1 text-sm text-gray-600">Logged in as: <strong>{{ user.name }}</strong> ({{ user.email }})</p>
                </div>

                <!-- Form to Create New Data -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Add a New Book</h3>
                    <form @submit.prevent="submit" class="flex flex-wrap gap-4">
                        <input v-model="form.title" placeholder="Book Title" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required />
                        <input v-model="form.author" placeholder="Author" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required />
                        <input v-model="form.isbn" placeholder="ISBN (Unique)" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" required />
                        <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Add Book
                        </button>
                    </form>
                </div>

                <!-- Display the Data -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Library Catalog</h3>
                    <ul class="divide-y divide-gray-200">
                        <li v-for="book in books" :key="book.id" class="py-3 flex justify-between">
                            <div>
                                <p class="font-bold">{{ book.title }}</p>
                                <p class="text-sm text-gray-500">{{ book.author }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs bg-gray-100 px-2 py-1 rounded">ISBN: {{ book.isbn }}</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>


4. Customizing the Logo
Breeze uses a specific component for the logo. You only need to change it in one file, and it will update on the Login, Register, and Dashboard pages.
Open resources/js/Components/ApplicationLogo.vue:
vue

<template>
    <!-- Replace the SVG with your own or a library icon -->
    <svg class="w-12 h-12 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 3L1 9L12 15L21 10.09V17H23V9M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z" />
    </svg>
    <span class="font-bold text-xl ml-2">BookWise</span>
</template>

Use code with caution.












5. Routing (routes/web.php)
Make sure your dashboard route is protected by the auth middleware:
php

use App\Http\Controllers\BookController;

Route::middleware(['auth', 'verified'])->group(function () {
    // This combines your dashboard view with the book data
    Route::get('/dashboard', [BookController::class, 'index'])->name('dashboard');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
});


<!-- Frontend (Vue.js Components)
A. Custom Logo Component
Update the application branding in one place.
resources/js/Components/ApplicationLogo.vue -->
<template>
    <div class="flex items-center gap-2">
        <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span class="font-bold text-xl tracking-tight text-gray-800">LibriFlow</span>
    </div>
</template>



<!--  The Dashboard (Protected Page)
This page displays user info, a form to add books, and the library list.
resources/js/Pages/Dashboard.vue -->
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;
const props = defineProps({ books: Array });

const form = useForm({
    title: '',
    author: '',
    isbn: '',
});

const submit = () => {
    form.post(route('books.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Library Dashboard</h2>
        </template>

        <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- User Info Section -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <p class="text-gray-600">Welcome back,</p>
                <h3 class="text-lg font-bold">{{ user.name }}</h3>
                <p class="text-sm text-indigo-600">{{ user.email }}</p>
            </div>

            <!-- Create New Book Form -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h4 class="font-bold mb-4">Add New Book</h4>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input v-model="form.title" type="text" placeholder="Book Title" class="border rounded p-2" />
                    <input v-model="form.author" type="text" placeholder="Author" class="border rounded p-2" />
                    <input v-model="form.isbn" type="text" placeholder="ISBN" class="border rounded p-2" />
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Add Book</button>
                </form>
            </div>

            <!-- Book List Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Title</th>
                            <th class="py-2">Author</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="book in books" :key="book.id" class="border-b">
                            <td class="py-2">{{ book.title }}</td>
                            <td class="py-2">{{ book.author }}</td>
                            <td class="py-2">
                                <span :class="book.is_available ? 'text-green-600' : 'text-red-600'">
                                    {{ book.is_available ? 'Available' : 'Borrowed' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
