<?php

namespace App\Form;

use App\Entity\Zdarzenie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ZdarzenieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b
            ->add('typ_zdarzenia', ChoiceType::class, [
                'label' => 'Typ zdarzenia',
                'choices' => [
                    'Pożar' => 'pozar',
                    'Wypadek' => 'wypadek',
                    'Miejscowe zagrożenie' => 'miejscowe',
                    'Alarm fałszywy' => 'falszywy',
                    'Inne' => 'inne',
                ],
            ])
            ->add('adres', TextType::class, ['label' => 'Adres'])
            ->add('opis', TextareaType::class, [
                'label' => 'Opis',
                'required' => false,
            ])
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
            'data_class' => Zdarzenie::class,
        ]);
    }
}
