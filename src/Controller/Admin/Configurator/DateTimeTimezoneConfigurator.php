<?php

namespace App\Controller\Admin\Configurator;

use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldConfiguratorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class DateTimeTimezoneConfigurator implements FieldConfiguratorInterface
{

    /**
     * @inheritDoc
     */
    public function supports(FieldDto $field, EntityDto $entityDto): bool
    {
        return DateTimeField::class === $field->getFieldFqcn()
            || DateTimeType::class === $field->getFormType();
    }

    /**
     * @inheritDoc
     */
    public function configure(FieldDto $field, EntityDto $entityDto, AdminContext $context): void
    {
        $timezone = $field->getCustomOption(DateTimeField::OPTION_TIMEZONE) ?? 'Europe/Rome';

        $field->setCustomOption(DateTimeField::OPTION_TIMEZONE, $timezone);
        $field->setFormTypeOptionIfNotSet('view_timezone', $timezone);
    }
}
