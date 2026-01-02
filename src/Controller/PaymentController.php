<?php

namespace App\Controller;

use App\Entity\Payment;
use App\Form\PaymentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class PaymentController extends AbstractController
{
    #[Route('/checkout/payment', name: 'app_checkout_payment')]
    public function payment(
        Request $request,
        EntityManagerInterface $entityManager,
        Security $security
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $user = $security->getUser();
        $payment = new Payment();
        $payment->setUser($user);
        
        // In a real app, you would get this from the cart/session
        $payment->setAmount(0); // Set default amount, should be calculated from cart
        
        $form = $this->createForm(PaymentType::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Process payment here (integrate with payment gateway in a real app)
            $payment->setStatus('completed');
            $payment->setTransactionId(uniqid('pay_'));
            
            $entityManager->persist($payment);
            $entityManager->flush();

            $this->addFlash('success', 'Payment successful! Thank you for your order.');
            return $this->redirectToRoute('app_payment_confirmation', ['id' => $payment->getId()]);
        }

        return $this->render('payment/checkout.html.twig', [
            'paymentForm' => $form->createView(),
        ]);
    }

    #[Route('/payment/confirmation/{id}', name: 'app_payment_confirmation')]
    public function confirmation(Payment $payment): Response
    {
        $this->denyAccessUnlessGranted('VIEW', $payment);
        
        return $this->render('payment/confirmation.html.twig', [
            'payment' => $payment,
        ]);
    }
}
