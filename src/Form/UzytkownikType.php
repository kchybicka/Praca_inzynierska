<?php

namespace App\Form;

use App\Entity\Uzytkownik;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UzytkownikType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b
            ->add('imie', TextType::class, ['label' => 'Imię'])
            ->add('nazwisko', TextType::class, ['label' => 'Nazwisko'])
            ->add('email', EmailType::class, ['label' => 'Email'])
            ->add('rola', ChoiceType::class, [
                'label' => 'Rola',
                'choices' => [
                    'Strażak' => 'strazak',
                    'Administrator' => 'administrator',
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Hasło',
                'mapped' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Uzytkownik::class,
        ]);
    }
}
