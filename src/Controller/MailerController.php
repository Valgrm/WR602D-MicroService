<?php

namespace App\Controller;

use App\Service\MailerService;
use App\Service\Utils\RequestChecker;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class MailerController extends AbstractController
{
    public function __construct(
        private readonly MailerService $mailerService,
        private readonly RequestChecker $requestChecker,
    ) {
    }

    #[Route('/send-mail', name: 'send_mail', methods: [Request::METHOD_POST])]
    public function index(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $missingFieldResponse = $this->requestChecker->checkRequiredFields($data ?? [], ['to', 'subject', 'message']);
        if ($missingFieldResponse) {
            return $missingFieldResponse;
        }

        $email = filter_var($data['to'], FILTER_SANITIZE_EMAIL);

        $checkEmailResponse = $this->requestChecker->checkEmail($email);
        if ($checkEmailResponse) {
            return $checkEmailResponse;
        }

        $this->mailerService->sendEmail($email, $data['subject'], $data['message']);

        return new JsonResponse(['message' => 'Mail sent!', 'status' => 200]);
    }
}
