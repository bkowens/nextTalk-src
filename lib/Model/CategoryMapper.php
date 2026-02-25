<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Talk\Model;

use OCP\AppFramework\Db\DoesNotExistException;
use OCP\AppFramework\Db\QBMapper;
use OCP\DB\QueryBuilder\IQueryBuilder;
use OCP\IDBConnection;

/**
 * @method Category mapRowToEntity(array $row)
 * @method Category findEntity(IQueryBuilder $query)
 * @method list<Category> findEntities(IQueryBuilder $query)
 * @template-extends QBMapper<Category>
 */
class CategoryMapper extends QBMapper {

	public function __construct(IDBConnection $db) {
		parent::__construct($db, 'talk_categories', Category::class);
	}

	/**
	 * @return list<Category>
	 */
	public function findAll(): array {
		$query = $this->db->getQueryBuilder();
		$query->select('*')
			->from($this->getTableName())
			->orderBy('name', 'ASC');

		return $this->findEntities($query);
	}

	/**
	 * @throws DoesNotExistException
	 */
	public function findById(int $id): Category {
		$query = $this->db->getQueryBuilder();
		$query->select('*')
			->from($this->getTableName())
			->where($query->expr()->eq('id', $query->createNamedParameter($id, IQueryBuilder::PARAM_INT)));

		return $this->findEntity($query);
	}

	public function clearFromRooms(int $categoryId): void {
		$update = $this->db->getQueryBuilder();
		$update->update('talk_rooms')
			->set('category_id', $update->createNamedParameter(null, IQueryBuilder::PARAM_NULL))
			->where($update->expr()->eq('category_id', $update->createNamedParameter($categoryId, IQueryBuilder::PARAM_INT)));
		$update->executeStatement();
	}
}
