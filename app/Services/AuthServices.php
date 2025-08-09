<?php 
namespace App\Services;

use App\Repositories\AuthRepositories;
use Illuminate\Http\UploadedFile;

class AuthServices{

    private AuthRepositories $authRepositories;

    public function __construct(AuthRepositories $authRepositories)
    {
        $this->authRepositories = $authRepositories;
    }

    public function register(array $data){
        if(isset($data['photo']) && $data['photo'] instanceof UploadedFile){
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }
        return $this->authRepositories->register($data);
    }

    public function login(array $data){
        return $this->authRepositories->login($data);
    }

    public function tokenLogin(array $data){
        return $this->authRepositories->tokenLogin($data);
    }

    public function uploadPhoto(UploadedFile $photo): string{
        return $photo->store('users', 'public');
    }

}

?>