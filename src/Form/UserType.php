<?php
namespace App\Form;

use App\Entity\User;                                          // l'entité liée au formulaire
use Symfony\Component\Form\AbstractType;                      // classe de base d'un formulaire
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;    // champ à cases à cocher
use Symfony\Component\Form\FormBuilderInterface;              // outil pour construire le formulaire
use Symfony\Component\OptionsResolver\OptionsResolver;        // réglages du formulaire

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')                                    // champ e-mail
            ->add('roles', ChoiceType::class, [               // champ rôles, en cases à cocher
                'choices' => ['Administrateur' => 'ROLE_ADMIN'], // libellé => valeur enregistrée
                'multiple' => true,                           // on peut en cocher plusieurs
                'expanded' => true,                           // cases à cocher au lieu d'une liste
                'required' => false,                          // facultatif : tout décoché = simple utilisateur
            ])
        ;                                                     // le mot de passe n'est plus modifiable ici
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => User::class]); // ce formulaire travaille sur un User
    }
}
