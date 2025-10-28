<?php
namespace App\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Providers\Validator;

class CommentController extends BaseController {

	private $commentModel;
	private $postModel;
	private $userModel;

	public function __construct() {
		$this->commentModel = new Comment();
		$this->postModel = new Post();
		$this->userModel = new User();
	}

	public function create($post_id) {
		$post_id = (int)$post_id;
		$post = $this->postModel->read_single($post_id);

		if (!$post) {
			return $this->redirectWithMessage('error', 'Cannot comment: Parent post not found.', '/');
		}

		$allUsers = $this->userModel->read_all();

		$this->render('comment/create', [ 
			'title' => 'Add Comment to: ' . $post['title'],
			'post_id' => $post_id,
			'users' => $allUsers,
		]);
	}

	public function store($post_id) {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to create comment.', '/');
		}
		
		$post_id = (int)$post_id;
		$redirectPath = '/comment/create/' . $post_id; // failure

		$validator = new Validator();
		
		$validator->field('comment_text', $_POST['comment_text'])
			->required()
			->min(3)
			->max(500);

		$validator->field('user_id', $_POST['user_id'], 'Author ID')
			->required()
			->int();
		
		// fail, redirect
		if (!$validator->isSuccess()) {
			$error_message = implode(' ', $validator->getErrors());
			return $this->redirectWithMessage(
				'error', 
				$error_message, 
				$redirectPath
			);
		}
		
		$this->commentModel->comment_text = htmlspecialchars($_POST['comment_text']);
		$this->commentModel->user_id = (int)$_POST['user_id'];
		$this->commentModel->post_id = $post_id;

		$newId = $this->commentModel->create();
		
		if ($newId) {
			// success
			return $this->redirectWithMessage('success', 'Comment created successfully.', '/');
		} else {
			// fail
			return $this->redirectWithMessage('error', 'Error creating the comment.', $redirectPath);
		}
	}

	public function edit($id) {
		$commentId = (int) $id;
		$commentData = $this->commentModel->read_single($commentId);

		if (!$commentData) {
			return $this->redirectWithMessage('error', 'Comment not found for editing.', '/');
		}

		$allUsers = $this->userModel->read_all();

		$this->render('comment/edit', [
			'title' => 'Edit Comment',
			'commentData' => $commentData,
			'users' => $allUsers,
		]);
	}

	public function update($id) {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			return $this->redirectWithMessage('error', 'Invalid request to update comment.', '/');
		}
		
		$commentId = (int) $id; 
		$redirectPath = '/comment/edit/' . $commentId; // on fail

		$validator = new Validator();
		
		$validator->field('comment_text', $_POST['comment_text'] ?? '')
				  ->required()
				  ->min(3)
				  ->max(500);

		$validator->field('user_id', $_POST['user_id'] ?? '', 'Author ID')
				  ->required()
				  ->int();
		
		// fail, redirect
		if (!$validator->isSuccess()) {
			$error_message = implode(' ', $validator->getErrors());
			return $this->redirectWithMessage(
				'error', 
				$error_message, 
				$redirectPath
			);
		}

		$this->commentModel->id = $commentId; 
		$this->commentModel->comment_text = htmlspecialchars($_POST['comment_text']);
		$this->commentModel->user_id = (int)$_POST['user_id'];
		
		if ($this->commentModel->updateComment()) { 
			return $this->redirectWithMessage('success', 'Comment updated successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Error updating the comment.', $redirectPath);
		}
	}

	public function destroy($id) {
		$commentId = (int) $id;

		if ($this->commentModel->deleteComment($commentId)) {
			return $this->redirectWithMessage('success', 'Comment deleted successfully.', '/');
		} else {
			return $this->redirectWithMessage('error', 'Could not delete comment.', '/');
		}
	}
}