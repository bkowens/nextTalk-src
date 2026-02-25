<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Talk\Service;

use OCA\Talk\Model\Category;
use OCA\Talk\Model\CategoryMapper;
use OCA\Talk\Room;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\DB\QueryBuilder\IQueryBuilder;
use OCP\IDBConnection;

class CategoryService {

	public function __construct(
		private CategoryMapper $categoryMapper,
		private IDBConnection $db,
	) {
	}

	/**
	 * @return list<Category>
	 */
	public function getCategories(): array {
		return $this->categoryMapper->findAll();
	}

	/**
	 * @throws \InvalidArgumentException when name is empty or exceeds max length
	 */
	public function createCategory(string $name, string $description): Category {
		$name = trim($name);
		if ($name === '' || strlen($name) > Category::NAME_MAX_LENGTH) {
			throw new \InvalidArgumentException('name');
		}

		$category = new Category();
		$category->setName($name);
		$category->setDescription($description !== '' ? $description : null);

		return $this->categoryMapper->insert($category);
	}

	/**
	 * @throws DoesNotExistException when category does not exist
	 */
	public function deleteCategory(int $id): void {
		$category = $this->categoryMapper->findById($id);
		$this->categoryMapper->clearFromRooms($id);
		$this->categoryMapper->delete($category);
	}

	/**
	 * @throws \InvalidArgumentException when categoryId references a non-existent category
	 */
	public function setRoomCategory(Room $room, ?int $categoryId): void {
		if ($categoryId !== null) {
			// Validate the category exists
			$this->categoryMapper->findById($categoryId);
		}

		$update = $this->db->getQueryBuilder();
		if ($categoryId === null) {
			$update->update('talk_rooms')
				->set('category_id', $update->createNamedParameter(null, IQueryBuilder::PARAM_NULL))
				->where($update->expr()->eq('id', $update->createNamedParameter($room->getId(), IQueryBuilder::PARAM_INT)));
		} else {
			$update->update('talk_rooms')
				->set('category_id', $update->createNamedParameter($categoryId, IQueryBuilder::PARAM_INT))
				->where($update->expr()->eq('id', $update->createNamedParameter($room->getId(), IQueryBuilder::PARAM_INT)));
		}
		$update->executeStatement();

		$room->setCategoryId($categoryId);
	}
}
