<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

/**
 * Contrôleur principal
 * 
 * Développé par BOUBZIZ Ramdane
 * E-mail : ramdane-@hotmail.fr
 * Pour le cabinet d'expertise comptable AMP Conseils
 * Le 17/04/2023
 */
class MainController extends AbstractController
{
    /**
     * Page d'accueil
     */
    #[Route("/", name: "app_index")]
    public function index(): Response
    {
        // Retourne la page d'accueil
        return $this->render('main/index.html.twig');
    }

    /**
     * Page contacts
     */
    #[Route("/contacts", name: "app_contacts")]
    public function contacts(Request $request, MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {
            $ampMail = $request->request->get('ampMail');
            $nom = $request->request->get('nom');
            $adresse = $request->request->get('adresse');
            $prenom = $request->request->get('prenom');
            $mail = $request->request->get('mail');
            $tel = $request->request->get('tel');
            $mess = $request->request->get('message');
    
            if (!empty($nom) && !empty($prenom) && !empty($mail) && !empty($mess) && !empty($ampMail) && !empty($tel) && !empty($adresse)) {
                if (\filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                    $email = (new Email())
                        ->from('ampconseils.expertcomptable@gmail.com')
                        ->to('s.chetara@ampconseils.com')
                        ->subject("Expression de besoin de $nom $prenom via site web AMP Conseils")
                        ->html($this->renderView('main/email_contacts.html.twig', [
                            'nom' => $nom,
                            'prenom' => $prenom,
                            'tel' => $tel,
                            'adresse' => $adresse,
                            'mail' => $mail,
                            'ampMail' => $ampMail,
                            'message' => $mess,
                        ]));

                    try {
                        $mailer->send($email);
                        $this->addFlash('success', 'Nous avons bien reçu votre message, nos équipes vous répondront dans les plus brefs délais !');
                    } catch (\Exception $e) {
                        $this->addFlash('danger', "Erreur lors de l'envoi de l'e-mail : " . $e->getMessage());
                    }
    
                } else {
                    $this->addFlash('danger', "L'e-mail fourni n'est pas valide.");
                }
            } else {
                $this->addFlash('danger', "Tous les champs requis doivent être remplis.");
            }
    
            return $this->redirectToRoute('app_contacts');
        }
    
        return $this->render('main/contacts.html.twig');
    }

    /**
     * Page missions
     */
    #[Route("/missions", name: "app_missions")]
    public function missions(): Response
    {
        // Retourne la page missions
        return $this->render('main/missions.html.twig');
    }

    /**
     * Page mentions légales
     */
    #[Route("/legal", name: "app_legal")]
    public function legal(): Response
    {
        // Retourne la page mentions légales
        return $this->render('main/legal.html.twig');
    }
}
