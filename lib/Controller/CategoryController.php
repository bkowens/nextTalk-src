<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Talk\Controller;

use OCA\Talk\Middleware\Attribute\RequireModeratorParticipant;
use OCA\Talk\Model\Category;
use OCA\Talk\ResponseDefinitions;
use OCA\Talk\Service\CategoryService;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\AppFramework\Http;
use OCP\AppFramework\Http\Attribute\ApiRoute;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\DataResponse;
use OCP\IRequest;

/**
 * @psalm-import-type TalkCategory from ResponseDefinitions
 */
class CategoryController extends AEnvironmentAwareOCSController {
	public function __construct(
		string $appName,
		IRequest $request,
		protected CategoryService $categoryService,
	) {
		parent::__construct($appName, $request);
	}

	/**
	 * List all conversation categories
	 *
	 * Required capability: `categories-v1`
	 *
	 * @return DataResponse<Http::STATUS_OK, list<TalkCategory>, array{}>
	 *
	 * 200: List of categories
	 */
	#[NoAdminRequired]
	#[ApiRoute(verb: 'GET', url: '/api/{apiVersion}/category', requirements: ['apiVersion' => '(v1)'])]
	public function getCategories(): DataResponse {
		$categories = $this->categoryService->getCategories();
		$result = array_map(static fn (Category $category): array => $category->jsonSerialize(), $categories);
		return new DataResponse($result, Http::STATUS_OK);
	}

	/**
	 * Create a new conversation category
	 *
	 * Required capability: `categories-v1`
	 *
	 * @param string $name Name of the category (max 255 characters)
	 * @param string $description Optional description of the category
	 * @return DataResponse<Http::STATUS_CREATED, TalkCategory, array{}>|DataResponse<Http::STATUS_BAD_REQUEST, array{error: 'name'}, array{}>
	 *
	 * 201: Category created successfully
	 * 400: Invalid category name
	 */
	#[ApiRoute(verb: 'POST', url: '/api/{apiVersion}/category', requirements: ['apiVersion' => '(v1)'])]
	public function createCategory(string $name, string $description = ''): DataResponse {
		try {
			$category = $this->categoryService->createCategory($name, $description);
			return new DataResponse($category->jsonSerialize(), Http::STATUS_CREATED);
		} catch (\InvalidArgumentException $e) {
			/** @var 'name' $message */
			$message = $e->getMessage();
			return new DataResponse(['error' => $message], Http::STATUS_BAD_REQUEST);
		}
	}

	/**
	 * Delete a conversation category
	 *
	 * Required capability: `categories-v1`
	 *
	 * @param int $categoryId ID of the category to delete
	 * @return DataResponse<Http::STATUS_OK, null, array{}>|DataResponse<Http::STATUS_NOT_FOUND, null, array{}>
	 *
	 * 200: Category deleted successfully
	 * 404: Category not found
	 */
	#[ApiRoute(verb: 'DELETE', url: '/api/{apiVersion}/category/{categoryId}', requirements: ['apiVersion' => '(v1)', 'categoryId' => '[0-9]+'])]
	public function deleteCategory(int $categoryId): DataResponse {
		try {
			$this->categoryService->deleteCategory($categoryId);
			return new DataResponse(null, Http::STATUS_OK);
		} catch (DoesNotExistException) {
			return new DataResponse(null, Http::STATUS_NOT_FOUND);
		}
	}

	/**
	 * Set the category of a conversation
	 *
	 * Required capability: `categories-v1`
	 *
	 * @param int|null $categoryId ID of the category to assign, or null/0 to remove
	 * @return DataResponse<Http::STATUS_OK, null, array{}>|DataResponse<Http::STATUS_NOT_FOUND, null, array{}>
	 *
	 * 200: Category set successfully
	 * 404: Category not found
	 */
	#[NoAdminRequired]
	#[RequireModeratorParticipant]
	#[ApiRoute(verb: 'PUT', url: '/api/{apiVersion}/room/{token}/category', requirements: ['apiVersion' => '(v1)', 'token' => '[a-z0-9]{4,30}'])]
	public function setRoomCategory(?int $categoryId): DataResponse {
		$categoryId = $categoryId === 0 ? null : $categoryId;
		try {
			$this->categoryService->setRoomCategory($this->room, $categoryId);
			return new DataResponse(null, Http::STATUS_OK);
		} catch (DoesNotExistException) {
			return new DataResponse(null, Http::STATUS_NOT_FOUND);
		}
	}
}
