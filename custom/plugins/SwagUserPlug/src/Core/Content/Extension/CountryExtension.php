<?php

declare(strict_types=1);

namespace SwagUserPlug\Core\Content\Extension;

use Shopware\Core\Content\Media\MediaDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\CascadeDelete;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\System\Country\CountryDefinition;
use SwagUserPlug\Core\Content\User\SwagUserDefinition;

class CountryExtension extends EntityExtension
{
    public function extendFields(FieldCollection $collection): void
    {
      $collection->add(
            new OneToManyAssociationField(
                'swagUsers',
                SwagUserDefinition::class,
                'country_id',
                SwagUserDefinition::class
            )
        );
    }
    public function getDefinitionClass(): string
    {
        return CountryDefinition::class;
    }
    public function getEntityName(): string
    {
        return SwagUserDefinition::ENTITY_NAME;
    }
}
