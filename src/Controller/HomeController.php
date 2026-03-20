<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController {
	#[Route('/', 'accueil')]
	public function index(ProductRepository $repo) {
        $product = $repo->find(1);
        $products = $repo->findAll();
        $cheapestProduct = $repo->findBetween(100, 10000);
        var_dump($cheapestProduct);
		return $this->render('products.html.twig', ['product'=>$product, 'products'=>$products]);
	}

    #[Route('/product/{id}', 'details')]
	public function details(Product $product) {
		return $this->render('products.html.twig', ['product'=>$product]);
	}

    #[Route('/product/{id}/delete', 'delete')]
	public function delete(Product $product, EntityManagerInterface $em) {
        try {
            $em->remove($product);
            $em->flush();
            $this->addFlash("success", "Supprimer avec succes");
        } catch(Exception $e) {
            $this->addFlash("danger", "Erreur lors de la suppression");
        }
		return $this->redirectToRoute("accueil");
	}
}