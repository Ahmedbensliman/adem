<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class MenuController extends AbstractController
{
    #[Route('/menu', name: 'app_menu')]
    public function index(SessionInterface $session): Response
    {
        // Sample menu data - in a real app, this would come from a database
        $menuItems = [
            [
                'id' => 1,
                'name' => 'Salade César Premium',
                'description' => 'Laitue fraîche, poulet grillé, parmesan, croutons maison',
                'price' => 15.99,
                'category' => 'Salades',
                'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
                'badge' => 'Populaire'
            ],
            [
                'id' => 2,
                'name' => 'Pizza Margherita',
                'description' => 'Sauce tomate, mozzarella di bufala, basilic frais',
                'price' => 18.99,
                'category' => 'Pizzas',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600',
                'badge' => 'Nouveau'
            ],
            [
                'id' => 3,
                'name' => 'Pancakes Gourmands',
                'description' => 'Pancakes moelleux, fruits frais, sirop d\'érable',
                'price' => 12.99,
                'category' => 'Desserts',
                'image' => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600',
                'badge' => null
            ],
            [
                'id' => 4,
                'name' => 'Filet de Bœuf',
                'description' => 'Bœuf tendre, légumes de saison, sauce au poivre',
                'price' => 28.99,
                'category' => 'Plats principaux',
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600',
                'badge' => 'Chef\'s Choice'
            ],
            [
                'id' => 5,
                'name' => 'Burger Maison',
                'description' => 'Pain brioche, steak 150g, cheddar, bacon, oignons rings',
                'price' => 16.99,
                'category' => 'Plats principaux',
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9457c59f0?w=600',
                'badge' => null
            ],
            [
                'id' => 6,
                'name' => 'Tiramisu',
                'description' => 'Café, mascarpone, cacao, biscuits savoiardi',
                'price' => 8.99,
                'category' => 'Desserts',
                'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=600',
                'badge' => null
            ]
        ];

        // Get cart from session
        $cart = $session->get('cart', []);
        $cartCount = array_sum($cart);

        return $this->render('menu/index.html.twig', [
            'menuItems' => $menuItems,
            'cartCount' => $cartCount
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add')]
    public function addToCart(int $id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        
        if (!isset($cart[$id])) {
            $cart[$id] = 0;
        }
        
        $cart[$id]++;
        
        $session->set('cart', $cart);
        
        $this->addFlash('success', 'Article ajouté au panier!');
        
        return $this->redirectToRoute('app_menu');
    }

    #[Route('/cart', name: 'app_cart')]
    public function viewCart(SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        
        if (empty($cart)) {
            return $this->render('cart/empty.html.twig');
        }

        // Sample menu items - in a real app, fetch from database
        $menuItems = [
            1 => ['name' => 'Salade César Premium', 'price' => 15.99],
            2 => ['name' => 'Pizza Margherita', 'price' => 18.99],
            3 => ['name' => 'Pancakes Gourmands', 'price' => 12.99],
            4 => ['name' => 'Filet de Bœuf', 'price' => 28.99],
            5 => ['name' => 'Burger Maison', 'price' => 16.99],
            6 => ['name' => 'Tiramisu', 'price' => 8.99]
        ];

        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            if (isset($menuItems[$id])) {
                $item = $menuItems[$id];
                $subtotal = $item['price'] * $quantity;
                $total += $subtotal;
                
                $cartItems[] = [
                    'id' => $id,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

        return $this->render('cart/index.html.twig', [
            'cartItems' => $cartItems,
            'total' => $total,
            'delivery' => 3.99,
            'grandTotal' => $total + 3.99
        ]);
    }

    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clearCart(SessionInterface $session): Response
    {
        $session->remove('cart');
        
        $this->addFlash('success', 'Panier vidé!');
        
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function removeFromCart(int $id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $session->set('cart', $cart);
            
            $this->addFlash('success', 'Article retiré du panier!');
        }
        
        return $this->redirectToRoute('app_cart');
    }
}
