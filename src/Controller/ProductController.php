<?php
// src/Controller/ProductController.php

namespace App\Controller;

use App\Entity\Produit;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    // ✅ Afficher tous les produits
    #[Route('/products', name: 'product_index')]
    public function index(ProduitRepository $repo): Response
    {
        $produits = $repo->findAll();
        return $this->render('product/index.html.twig', [
            'produits' => $produits
        ]);
    }

    // ✅ Ajouter un produit
    #[Route('/product/add', name: 'product_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $produit = new Produit();

        if ($request->isMethod('POST')) {
            $produit->setNom($request->request->get('nom'));
            $produit->setPrix($request->request->get('prix'));
            $produit->setDescription($request->request->get('description'));
            $produit->setImage($request->request->get('image'));

            $em->persist($produit);
            $em->flush();

            return $this->redirectToRoute('product_index');
        }

        return $this->render('product/add.html.twig');
    }

    // ✅ Supprimer un produit
    #[Route('/product/delete/{id}', name: 'product_delete')]
    public function delete(int $id, ProduitRepository $repo, EntityManagerInterface $em): Response
    {
        $produit = $repo->find($id);

        if ($produit) {
            $em->remove($produit);
            $em->flush();
        }

        return $this->redirectToRoute('product_index');
    }

    // ✅ Modifier un produit
    #[Route('/product/edit/{id}', name: 'product_edit')]
    public function edit(int $id, Request $request, ProduitRepository $repo, EntityManagerInterface $em): Response
    {
        $produit = $repo->find($id);

        if ($request->isMethod('POST')) {
            $produit->setNom($request->request->get('nom'));
            $produit->setPrix($request->request->get('prix'));
            $produit->setDescription($request->request->get('description'));
            $produit->setImage($request->request->get('image'));

            $em->flush();

            return $this->redirectToRoute('product_index');
        }

        return $this->render('product/edit.html.twig', [
            'produit' => $produit
        ]);
    }
}
