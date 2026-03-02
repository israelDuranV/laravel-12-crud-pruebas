<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::where("user_id", auth()->id())->paginate();
        return view("books.index",["books"=>$books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("books.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "title"=>"string|max:200|unique:books,title",
            "author"=>"string|max:300",
            "stock"=>"integer",
            "price"=>"integer",
            "pages"=>"integer"
        ]);
        $validated["user_id"] = auth()->id();
        Book::create($validated);
        return redirect()->route("book.index")->with("success","Libro creado exitosamente");
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view("books.edit",["book"=>$book]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            "title"=>"required|string|max:200|unique:books,title,".$book->id,
            "author"=>"string|max:300",
            "stock"=>"integer",
            "price"=>"integer",
            "pages"=>"integer"
        ]);
        $validated["user_id"] = auth()->id();
        $book->update($validated);
        return redirect()->route("book.index")->with("success","Libro editado exitosamente");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route("book.index")->with("success","Libro eliminado exitosamente");
    }
}
