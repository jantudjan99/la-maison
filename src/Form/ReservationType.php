<?php

namespace App\Form;

use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\{
    TextType, EmailType, TelType, DateType, TimeType, IntegerType, TextareaType, CheckboxType
};
use Symfony\Component\Validator\Constraints as Assert;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Full Name',
                'constraints' => [new Assert\NotBlank()],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
                'constraints' => [new Assert\NotBlank(), new Assert\Email()],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Phone Number',
                'constraints' => [new Assert\NotBlank()],
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Reservation Date',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\GreaterThanOrEqual('today'),
                    new Assert\LessThanOrEqual('+30 days'),
                ],
            ])
            /*->add('time', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Time Slot',
            ])*/
            ->add('partySize', IntegerType::class, [
                'label' => 'Number of Guests',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Positive(),
                ],
            ])
            ->add('specialRequests', TextareaType::class, [
                'label' => 'Special Requests',
                'required' => false,
                'constraints' => [
                    new Assert\Length(max: 500)
                ]
            ])
            ->add('privateDining', CheckboxType::class, [
                'label' => 'Private Dining',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}