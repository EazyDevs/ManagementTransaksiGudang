<?php 

namespace App\Repositories;

use App\Models\Category;

class CategoryRepositories{
    //Mengambil Seluruh DATA Category (1)
    public function getAll(array $fields){
        // return Category::select($fields)->latest()->get();
        return Category::select($fields)->latest()->paginate(10);
    }
    //End Code (1)

    //Mengambil DATA berdasarkan ID (2)
    public function getById(int $id, array $fields){
        return Category::select($fields)->findOrFail($id);
    }
    //End Code(2)

    //Membuat Data Baru (3)
    public function create(array $data){
        return Category::create($data);
    }
    //End Code(3)

    //Update Data(4)
    public function update(int $id, array $data){
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }
    //End Code(4)

    //Hapus Data(5)
    public function delete(int $id){
        $category = Category::findOrFail($id);
        $category->delete();
    }
    // End Code(5)
}
?>