<?php

namespace App\Form;

use App\Entity\Pasajero;
use App\Entity\Furgoneta;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class PasajeroType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre_pasajero', TextType::class, [
                'label' => 'Nombre:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('apellidos_pasajero', TextType::class, [
                'label' => 'Apellidos:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('telefono_pasajero', TextType::class, [
                'label' => 'Teléfono:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('direccion_pasajero', TextType::class, [
                'label' => 'Dirección:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('movilidad_pasajero', ChoiceType::class, [
                'choices' => [
                    'Autónomo' => 'Autónomo',
                    'Bastón' => 'Bastón',
                    'Andador' => 'Andador',
                    'Silla de Ruedas' => 'Silla de Ruedas',
                ],
                'label' => 'Movilidad:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('furgoneta_m', EntityType::class, [
                'class' => Furgoneta::class,
                'choice_label' => 'nombre_furgoneta',
                'required' => false,
                'label' => 'Furgoneta (Mañana):',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('ruta_m', TextType::class, [
                'required' => false,
                'label' => 'Ruta (Mañana):',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('horario_m', TimeType::class, [
                'widget' => 'single_text',
                'required' => false,
                'label' => 'Horario (Mañana):',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('furgoneta_t', EntityType::class, [
                'class' => Furgoneta::class,
                'choice_label' => 'nombre_furgoneta',
                'required' => false,
                'label' => 'Furgoneta (Tarde):',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('ruta_t', TextType::class, [
                'required' => false,
                'label' => 'Ruta (Tarde):',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('horario_t', TimeType::class, [
                'widget' => 'single_text',
                'required' => false,
                'label' => 'Horario (Tarde):',
                'attr' => ['class' => 'input-formulario'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pasajero::class,
        ]);
    }
}
