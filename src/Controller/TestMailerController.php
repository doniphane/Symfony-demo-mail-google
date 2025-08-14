<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mime\Email;

final class TestMailerController extends AbstractController
{
    #[Route('/email')]
    public function sendEmail(MailerInterface $mailer)
    {
        $email = (new Email())
            ->from("trulesdoniphane974@gmail.com")
            ->to('trulesdoniphane974@gmail.com')
            ->subject('Time for Symfony Mailer!')
            ->text('Sending emails is fun again!')
            ->html('<p>See Twig integration for better HTML integration!</p>');
        $mailer->send($email);
        return new JsonResponse(["test" => true]);
    }
}
