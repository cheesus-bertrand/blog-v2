<?php
namespace App\Controllers;

use App\Models\Post; 
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;

class HomeController extends BaseController
{
	public function index() {
		$postModel = new Post();
		$userModel = new User();
		$categoryModel = new Category();
		$commentModel = new Comment(); 

		$posts = $postModel->read_all();
		$users = $userModel->read_all();
		$categories = $categoryModel->read_all();
		
		$userLookup = array_column($users, 'username', 'id');
		$categoryLookup = array_column($categories, 'name', 'id');

		foreach ($posts as $key => $post) {
			$posts[$key]['comments'] = $commentModel->read_by_post($post['id']);
		}
		
		$this->render('home/index', [ 
			'title' => "Bienvenue sur le Blog MVC",
			'posts' => $posts, 
			'userLookup' => $userLookup,
			'categoryLookup' => $categoryLookup,
			'users' => $users,
			'categories' => $categories,
		]);
	}
}