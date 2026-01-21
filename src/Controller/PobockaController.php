<?php

namespace App\Controller;

use App\Entity\Pobocka;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PobockaController extends AbstractController
{
    #[Route('/pobocka/create', name: 'create_pobocka')]
    public function createPobocka(EntityManagerInterface $entityManager): Response
    {
        $pobocka = new Pobocka();
        $pobocka->setCisloPopisne('123');
        $pobocka->setUlice('Jecna');
        $pobocka->setMesto('Praha');
        $pobocka->setKodZeme('CZ');
        $pobocka->setJmenoVedouciho('Jan Novak');

        $entityManager->persist($pobocka);
        $entityManager->flush();

        return new Response('Ulozena nova pobocka s id ' . $pobocka->getIdPobocka());
    }
}
