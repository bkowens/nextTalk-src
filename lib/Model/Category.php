<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Talk\Model;

use OCA\Talk\ResponseDefinitions;
use OCP\AppFramework\Db\Entity;
use OCP\DB\Types;

/**
 * @psalm-import-type TalkCategory from ResponseDefinitions
 *
 * @method void setId(int $id)
 * @method int getId()
 * @method void setName(string $name)
 * @method string getName()
 * @method void setDescription(?string $description)
 * @method null|string getDescription()
 */
class Category extends Entity implements \JsonSerializable {
	public const NAME_MAX_LENGTH = 255;

	protected string $name = '';
	protected ?string $description = null;

	public function __construct() {
		$this->addType('id', Types::BIGINT);
		$this->addType('name', Types::STRING);
		$this->addType('description', Types::TEXT);
	}

	/**
	 * @return TalkCategory
	 */
	#[\Override]
	public function jsonSerialize(): array {
		return [
			'id' => $this->getId(),
			'name' => $this->getName(),
			'description' => $this->getDescription() ?? '',
		];
	}
}
