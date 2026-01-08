<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating', ChoiceType::class, [
                'label' => 'Votre évaluation',
                'choices' => [
                    '⭐ 1 étoile - Très décevant' => 1,
                    '⭐⭐ 2 étoiles - Décevant' => 2,
                    '⭐⭐⭐ 3 étoiles - Correct' => 3,
                    '⭐⭐⭐⭐ 4 étoiles - Bien' => 4,
                    '⭐⭐⭐⭐⭐ 5 étoiles - Excellent' => 5,
                ],
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Choisir votre note'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}