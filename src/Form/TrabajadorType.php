<?php

namespace App\Form;

use App\Entity\Trabajador;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use App\Entity\Furgoneta;
use App\Repository\FurgonetaRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;

class TrabajadorType extends AbstractType
{
    public function __construct(private FurgonetaRepository $furgonetas)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $nuevo = $builder->getData()->getId() === null;
        $builder
            ->add('usuario', TextType::class, [
                'label' => 'Usuario:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Contraseña:',
                'mapped' => false,
                'required' => $nuevo,
                'constraints' => $nuevo ? [new NotBlank()] : [],
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('nombre_trabajador', TextType::class, [
                'label' => 'Nombre:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('apellidos_trabajador', TextType::class, [
                'label' => 'Apellidos:',
                'attr' => ['class' => 'input-formulario'],
            ])
            ->add('telefono_trabajador', TextType::class, [
                'label' => 'Teléfono:',
                'attr' => ['class' => 'input-formulario'],
            ]);

        if (!$nuevo) {
            $disponibles = $this->furgonetas->buscarFurgonetasSinAsignar();
            $actual = $builder->getData()->getFurgoneta();
            $builder->add('furgoneta', EntityType::class, [
                'class' => Furgoneta::class,
                'mapped' => false,
                'required' => false,
                'placeholder' => $actual?->getNombreFurgoneta() ?? ($disponibles ? 'Selecciona una furgoneta' : 'No hay furgonetas disponibles'),
                'choice_label' => 'nombre_furgoneta',
                'choices' => $disponibles,
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Trabajador::class,
        ]);
    }
}
