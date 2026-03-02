<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Database\Factories\BookFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BookTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    public function test_index(): void
    {
        $user = User::factory()->create();
        $books = Book::factory()->count(3)->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->get(route('book.index'));
        $response->assertStatus(200);
    }
    public function test_edit(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->get(route('book.edit', $book));
        $response->assertStatus(200);
    }
    public function test_store(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('book.store', [
            "title" => "Cien años de soledad",
            "author" => "Octavio Paz",
            "stock" => 20,
            "price" => 120,
            "user_id" => $user->id,
            "pages" => 325
        ]));
        $response->assertRedirect(route('book.index'));
        $this->assertDatabaseHas('books',[
                "title" => "Cien años de soledad",
                "author" => "Octavio Paz",
            ]);
    }
    public function test_update(): void
    {
        $user = User::factory()->create();
        $book = Book::Factory()->create([
            "title" => "Cien años de soledad",
            "author" => "Octavio Paz",
            "stock" => 20,
            "price" => 120,
            "user_id" => $user->id,
            "pages" => 325
        ]);
        $response = $this->actingAs($user)->put(route('book.update',$book), [
            "author" => "Octavio Taz",
        ]);
        $response->assertRedirect(route('book.index'));
        $this->assertDatabaseHas('books',[
                "title" => "Cien años de soledad",
                "author" => "Octavio Taz",
            ]);
    }
    public function test_delete(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->delete(route('book.destroy', $book));
        $response->assertRedirect(route('book.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }
}
