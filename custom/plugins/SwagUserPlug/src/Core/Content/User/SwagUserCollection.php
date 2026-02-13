<?php declare(strict_types=1);

namespace SwagUserPlug\Core\Content\User;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @package framework
 * @method void                add(SwagUserEntity $entity)
 * @method void                set(string $key, SwagUserEntity $entity)
 * @method SwagUserEntity[]    getIterator()
 * @method SwagUserEntity[]    getElements()
 * @method SwagUserEntity|null get(string $key)
 * @method SwagUserEntity|null first()
 * @method SwagUserEntity|null last()
 */
class SwagUserCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return SwagUserEntity::class;
    }
}