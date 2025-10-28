<?php
namespace App\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use App\Providers\Validator;

class PostController extends BaseController {

	private $postModel;
	private $categoryModel;
	private $userModel;

	public function __construct() {
		$this->postModel = new Post();
		$this->categoryModel = new Category();
		$this->userModel = new User();
	}

	public function store() {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to create post.', '/');
		}

		$validator = new Validator();
		
		$validator->field('title', $_POST['title'])
			->required()
			->min(5)
			->max(255);

		$validator->field('content', $_POST['content'])
			->required();
				  
		$validator->field('user_id', $_POST['user_id'], 'Author ID')
			->required()
			->int();
				  
		$validator->field('category_id', $_POST['category_id'], 'Category ID')
			->required()
			->int();
		
		if (!$validator->isSuccess()) {
			
			return $this->redirectWithMessage(
				'error',
				implode(' ', $validator->getErrors()),
				'/'
			);
		}

		$this->postModel = new Post(); 
		$this->postModel->title = htmlspecialchars($_POST['title']);
		$this->postModel->content = htmlspecialchars($_POST['content']);
		$this->postModel->user_id = (int)$_POST['user_id'];
		$this->postModel->category_id = (int)$_POST['category_id'];

		$newId = $this->postModel->create();
		
		if ($newId) {
			return $this->redirectWithMessage('success', 'Article created successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Error creating the article.', '/');
		}
	}

	public function edit($id) {
		$postId = (int) $id;
		$postData = $this->postModel->read_single($postId);

		if (!$postData) {
			return $this->redirectWithMessage('error', 'Article not found for editing.', '/');
		}

		$allCategories = $this->categoryModel->read_all();
		$allUsers = $this->userModel->read_all();

		$this->render('post/edit', [
			'title' => 'Edit Post: ' . $postData['title'],
			'postData' => $postData,
			'allUsers' => $allUsers,
			'allCategories' => $allCategories,
		]);
	}

	public function update($id) {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to update post.', '/');
		}
		
		$postId = (int) $id;
		$validator = new Validator();
		
		$validator->field('title', $_POST['title'])
			->required()
			->min(5)
			->max(255);

		$validator->field('content', $_POST['content'])
			->required();
					
		$validator->field('user_id', $_POST['user_id'], 'Author ID')
			->required()
			->int();
					
		$validator->field('category_id', $_POST['category_id'], 'Category ID')
			->required()
			->int();
		
		if (!$validator->isSuccess()) {
			return $this->redirectWithMessage(
				'error',
				implode(' ', $validator->getErrors()),
				'/post/edit/' . $postId
			);
		}

		$this->postModel->id = $postId; 
		$this->postModel->title = htmlspecialchars($_POST['title']);
		$this->postModel->content = htmlspecialchars($_POST['content']);
		$this->postModel->user_id = (int)$_POST['user_id'];
		$this->postModel->category_id = (int)$_POST['category_id'];

		if ($this->postModel->updatePost()) { 
			return $this->redirectWithMessage('success', 'Article updated successfully.', '/');
		} else {
			// error
			return $this->redirectWithMessage('error', 'Error updating the article.', '/post/edit/' . $postId);
		}
	}

	public function destroy($id) {
		$postId = (int) $id;

		if ($this->postModel->deletePost($postId)) {
			return $this->redirectWithMessage('success', 'Article deleted successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Could not delete post.', '/');
		}
	}
}