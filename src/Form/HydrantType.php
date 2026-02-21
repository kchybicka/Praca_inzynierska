<?php

namespace App\Form;

use App\Entity\Hydrant;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HydrantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b
            ->add('szerokosc_geograficzna', NumberType::class, [
                'label' => 'Szerokość geograficzna',
                'scale' => 7,
            ])
            ->add('dlugosc_geograficzna', NumberType::class, [
                'label' => 'Długość geograficzna',
                'scale' => 7,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Hydrant::class,
        ]);
    }
}
