<?php 
namespace App\Services;

use App\Repositories\UserRepositories;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UserService{

    private UserRepositories $userRepositories;

    public function __construct(UserRepositories $userRepositories)
    {
        $this->userRepositories = $userRepositories;
    }

    public function getAll(array $fields){
        return $this->userRepositories->getAll($fields);
    }

    public function getById(int $id, array $fields){
        return $this->userRepositories->getById($id, $fields ?? ['*']);
    }

    public function create(array $data){
        $data['password'] = bcrypt($data['password']);

        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }

        return $this->userRepositories->create($data);
    }

public function update(int $id, array $data){
    $fields = ['*'];
    $user = $this->userRepositories->getById($id, $fields);

    if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
        if(!empty($user->photo)){
            $this->deletePhoto($user->photo);
        }
        $data['photo'] = $this->uploadPhoto($data['photo']);
    }
    return $this->userRepositories->update($id, $data);
}

// public function update(int $id, array $data)
// {
//      $user = $this->userRepositories->getById($id, ['*']);

//     if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
//         if (!empty($user->photo)) {
//             $this->deletePhoto($user->photo);
//         }
//         $data['photo'] = $this->uploadPhoto($data['photo']);
//     }

//     return $this->userRepositories->update($id, $data);
// }


 public function delete(int $id){
    $fields = ['*'];
    $user = $this->userRepositories->getById($id, $fields);

    if ($user->photo){
        $this->deletePhoto($user->photo);
    }
    $this->userRepositories->delete($id);
    }

    private function uploadPhoto(UploadedFile $photo){
        return $photo->store('users', 'public');
    }

     private function deletePhoto(string $photoPath){
        $relativePath = 'users/' . basename($photoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }



}


?>