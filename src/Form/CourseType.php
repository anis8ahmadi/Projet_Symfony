<?php

namespace App\Form;

use App\Entity\Course;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class CourseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du cours',
                'attr' => ['class' => 'form-control']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 5
                ]
            ])
            ->add('subject', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'name',
                'label' => 'Matière',
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Choisir une matière'
            ])
            ->add('schoolLevel', ChoiceType::class, [
                'label' => 'Niveau scolaire',
                'choices' => [
                    'Primaire' => 'Primaire',
                    'Collège' => 'Collège',
                    'Lycée' => 'Lycée',
                    'Université' => 'Université',
                    'Master' => 'Master',
                    'Doctorat' => 'Doctorat',
                ],
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Choisir un niveau'
            ])
            ->add('file', FileType::class, [
                'label' => 'Ressource pédagogique (PDF ou Vidéo)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'accept' => '.pdf,.mp4,.avi,.mov'
                ],
                'help' => 'Formats acceptés: PDF, MP4, AVI, MOV (max 50MB)',
                'constraints' => [
                    new File([
                        'maxSize' => '50M',
                        'mimeTypes' => [
                            'application/pdf',
                            'video/mp4',
                            'video/avi',
                            'video/quicktime'
                        ],
                        'mimeTypesMessage' => 'Veuillez uploader un fichier PDF ou vidéo valide',
                    ])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Course::class,
        ]);
    }
}