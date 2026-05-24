<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * Book details Add
     */
    public function storeBooks(Request $request)
    {
        DB::beginTransaction();

        try {

            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'price' => 'required|numeric',
                'published_date' => 'required|date',
                'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => 0,
                    'message' => $validator->errors()->first(),
                    'data' => null
                ], 200);
            }

            $imageName = null;

            if ($request->hasFile('cover_image')) {
                $image = $request->file('cover_image');
                $imageName = time().'_'.$image->getClientOriginalName();
                $image->move(public_path('uploads/books'), $imageName);
            }

            $book = Book::create([
                'title' => $request->title,
                'author' => $request->author,
                'price' => $request->price,
                'published_date' => $request->published_date,
                'cover_image' => $imageName,
            ]);

            DB::commit();
            return response()->json([
                'success' => 1,
                'message' => 'Book added successfully.',
                'data' => $book
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => 0,
                'message' => 'Something went wrong please try again.'.$e->getMessage(),
                'data' => null
            ], 200);
        }
    }

    /**
     * Book List with Pagination & Search
     */
    public function getBooks(Request $request)
    {
        $search = $request->search;
        $books = Book::active()
                    ->search($search)
                    ->latest()
                    ->paginate(10);
        
        if(!$books){
            return response()->json([
              'status' => 0,
              'message' => 'Books not found.',
              'data' => null
            ]);
        }

        $bookList = [];
        foreach ($books as $book) {
            $bookList[] = [
                'book_id'        => $book->id,
                'title'          => $book->title,
                'author'         => $book->author,
                'cover_image'    => url('/uploads/books/' . $book->cover_image),
                'price'          => $book->price,
                'published_date' => $book->published_date,
                'created_at'     => $book->created_at,
                'updated_at'     => $book->updated_at
            ];
        }

        return response()->json([
            'success' => 1,
            'message' => 'Book list fetched successfully.',
            'data' => $bookList
        ], 200);
    }

    /**
     * Book details show
     */
    public function bookdetailsShow(Request $request)
    {
         $validator = Validator::make($request->all(), [
                'book_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => 0,
                    'message' => $validator->errors()->first(),
                    'data' => null
                ], 200);
            }

       $bookId = $request->book_id;
       $book = Book::active()->find($bookId);
        if (!$book) {
            return response()->json([
                'success' => 0,
                'message' => 'Book not found.',
                'data' => null
            ], 200);
        }
        
        $bookdetails = [
                        'book_id' => $book->id,
                        'title' => $book->title,
                        'author' => $book->author,
                        'cover_image' => url('/uploads/books/'.$book->cover_image),
                        'price' => $book->price,
                        'published_date' => $book->published_date,
                        'created_at' => $book->created_at,
                        'updated_at' => $book->updated_at
                       ];


        return response()->json([
            'success' => 1,
            'data' => $bookdetails
        ], 200);
    }

    /**
     * Update Book details
     */
    public function updateBooks(Request $request)
    {
        DB::beginTransaction();

        try {

            $validator = Validator::make($request->all(), [
                'book_id' => 'required',
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'price' => 'required|numeric',
                'published_date' => 'required|date',
                'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => 0,
                    'message' => $validator->errors()->first(),
                    'data' => null
                ], 200);
            }
            
            $bookId = $request->book_id;
            $book = Book::active()->find($bookId);

            if (!$book) {
                return response()->json([
                    'success' => 0,
                    'message' => 'Book not found.',
                    'data' => null
                ], 200);
            }


            if ($request->hasFile('cover_image')) {
                $image = $request->file('cover_image');
                $imageName = time().'_'.$image->getClientOriginalName();
                $image->move(public_path('uploads/books'), $imageName);
                $book->cover_image = $imageName;
            }

            $book->title = $request->title;
            $book->author = $request->author;
            $book->price = $request->price;
            $book->published_date = $request->published_date;
            $book->save();

            DB::commit();

            return response()->json([
                'success' => 1,
                'message' => 'Book updated successfully.',
                'data' => $book
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => 0,
                'message' => $e->getMessage(),
                'data' => null
            ], 200);
        }
    }

    /**
     * Soft Delete Book
     */
    public function deleteBooks(Request $request)
    {
        $validator = Validator::make($request->all(), [
                'book_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => 0,
                    'message' => $validator->errors()->first(),
                    'data' => null
                ], 200);
            }

       $bookId = $request->book_id;

        $book = Book::active()->find($bookId);
        if (!$book) {
            return response()->json([
                'success' => 0,
                'message' => 'Book not found.',
                'data' => null
            ], 200);
        }
        $book->_deleted = 1;
        $book->save();
        return response()->json([
            'success' => 1,
            'message' => 'Book deleted successfully.',
            'data' => null
        ], 200);
    }
}