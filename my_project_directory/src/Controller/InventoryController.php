<?php

namespace App\Controller;

use App\Entity\Inventory;
use App\Repository\InventoryRepository;
use App\Repository\PlayerRepository;
use App\Repository\ItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InventoryController extends AbstractController
{
    #[Route('/inventory', name: 'app_inventory')]
    public function index(InventoryRepository $inventoryRepository): Response
    {
        $inventories = $inventoryRepository->createQueryBuilder('inv')
            ->select('inv.id', 'p.name as player', 'i.name as item')
            ->join('inv.player', 'p')
            ->join('inv.item', 'i')
            ->getQuery()
            ->getResult();
        return $this->render('inventory/index.html.twig', [
            'inventories' => $inventories,
        ]);
    }
    #[Route('/inventory/inventorycreateform', name: 'invformcreate', methods: ['GET'])]
    public function formCreate(Request $request, PlayerRepository $playerController, ItemRepository $itemController)
    {
        $players = $playerController->findAll();
        $items = $itemController->findAll();
        return $this->render('inventory/create.html.twig', [
            'players' => $players,
            'items' => $items,
        ]);
    }
    #[Route('/inventory/create', name: 'invcreate', methods: ['POST'])]
    public function create(Request $request, PlayerRepository $playerRepository, ItemRepository $itemRepository, ValidatorInterface $validator, EntityManagerInterface $entityManager): Response
    {
        $inventory = new Inventory();
        $playerId = $request->request->get('player');
        $itemId = $request->request->get('item');
        $player = $playerRepository->find($playerId);
        $item = $itemRepository->find($itemId);
        $inventory->addPlayer($player);
        $inventory->addItem($item);
        $errors = $validator->validate($inventory);
        if (count($errors) > 0) {
            return $this->render('item/fault.html.twig', [
                'errors' => $errors,
            ]);
        }
        $entityManager->persist($inventory);
        $entityManager->flush();
        return new Response('Успешно добавлен предмет: ' . $item->getName() . ' игроку ' . $player->getName());
    }
    #[Route('/inventory/updateform/{id}', name: 'invupdateform', methods: 'GET')]
    public function formUpdate(Inventory $inventory, PlayerRepository $playerRepository, ItemRepository $itemRepository)
    {
        $players = $playerRepository->findAll();
        $items = $itemRepository->findAll();
        return $this->render('inventory/renew.html.twig', [
            'inventory' => $inventory,
            'players' => $players,
            'items' => $items,
        ]);
    }
    #[Route('/inventory/update/{id}', name: 'inventory_update', methods: 'POST')]
    public function update(Request $request, Inventory $inventory, PlayerRepository $playerRepository, ItemRepository $itemRepository, ValidatorInterface $validator, EntityManagerInterface $entityManager): Response
    {
        $playerId = $request->request->get('player');
        $itemId = $request->request->get('item');

        $player = $playerRepository->find($playerId);
        $item = $itemRepository->find($itemId);

        $currentPlayers = $inventory->getPlayer();
        foreach ($currentPlayers as $currentPlayer) {
            $inventory->removePlayer($currentPlayer);
        }

        $currentItems = $inventory->getItem();
        foreach ($currentItems as $currentItem) {
            $inventory->removeItem($currentItem);
        }

        $inventory->addPlayer($player);
        $inventory->addItem($item);
        $errors = $validator->validate($inventory);
        if (count($errors) > 0) {
            return $this->render('item/fault.html.twig', [
                'errors' => $errors,
            ]);
        }
        $entityManager->flush();
        return new Response("Успешно обновлен инвентарь игрока: " . $player->getName());
    }
    #[Route('/inventory/delete/{id}', name: 'inventory_delete', methods: 'POST')]
    public function delete(Inventory $inventory, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($inventory);
        $entityManager->flush();
        return new Response("Успешно удалено");
    }
}