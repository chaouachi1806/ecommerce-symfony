<?php
namespace App\Controller;

use App\Entity\Produit;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    // ✅ Dashboard Admin - Liste des produits
    #[Route('/', name: 'admin_index')]
    public function index(ProduitRepository $repo): Response
    {
        $produits = $repo->findAll();
        return $this->render('admin/index.html.twig', [
            'produits' => $produits
        ]);
    }

    // ✅ Ajouter un produit
    #[Route('/add', name: 'admin_add')]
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

            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/add.html.twig');
    }

    // ✅ Modifier un produit
    #[Route('/edit/{id}', name: 'admin_edit')]
    public function edit(int $id, Request $request, ProduitRepository $repo, EntityManagerInterface $em): Response
    {
        $produit = $repo->find($id);

        if ($request->isMethod('POST')) {
            $produit->setNom($request->request->get('nom'));
            $produit->setPrix($request->request->get('prix'));
            $produit->setDescription($request->request->get('description'));
            $produit->setImage($request->request->get('image'));

            $em->flush();

            return $this->redirectToRoute('admin_index');
        }

        return $this->render('admin/edit.html.twig', [
            'produit' => $produit
        ]);
    }

    // ✅ Supprimer un produit
    #[Route('/delete/{id}', name: 'admin_delete')]
    public function delete(int $id, ProduitRepository $repo, EntityManagerInterface $em): Response
    {
        $produit = $repo->find($id);

        if ($produit) {
            $em->remove($produit);
            $em->flush();
        }

        return $this->redirectToRoute('admin_index');
    }
}