<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Inertia\Inertia;

class BookController extends Controller
{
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
    