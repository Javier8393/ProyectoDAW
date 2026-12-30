<?php

namespace App\Form;

use App\Entity\Furgoneta;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class FurgonetaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre_furgoneta', TextType::class, [
                'label' => 'Nombre:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('marca', TextType::class, [
                'label' => 'Marca:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('matricula', TextType::class, [
                'label' => 'Matrícula:',
                'attr' => ['class' => 'input-formulario'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Furgoneta::class,
        ]);
    }
}
