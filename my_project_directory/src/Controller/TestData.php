<?php

namespace App\Controller;

use App\Entity\Player;
use App\Entity\Item;
use App\Entity\Inventory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestData extends AbstractController
{
    #[Route('/fill-game-data', name: 'fill_game_data')]
    public function fillGameData(EntityManagerInterface $em): Response
    {
        $player1 = new Player();
        $player1->setName('Игрок1');
        $player1->setLevel(10);
        
        $player2 = new Player();
        $player2->setName('Игрок2');
        $player2->setLevel(25);
        
        $player3 = new Player();
        $player3->setName('Игрок3');
        $player3->setLevel(50);
        
        $em->persist($player1);
        $em->persist($player2);
        $em->persist($player3);
        $em->flush();

        $item1 = new Item();
        $item1->setName('Ржавый меч');
        $item1->setRarity('Обычный');
        $item1->setPrice(50);
        
        $item2 = new Item();
        $item2->setName('Золотой меч');
        $item2->setRarity('Редкий');
        $item2->setPrice(1000);
        
        $item3 = new Item();
        $item3->setName('Доспех дракона');
        $item3->setRarity('Эпический');
        $item3->setPrice(5000);
        
        $item4 = new Item();
        $item4->setName('Зелье здоровья');
        $item4->setRarity('Обычный');
        $item4->setPrice(25);
        
        $item5 = new Item();
        $item5->setName('Кольцо маны');
        $item5->setRarity('Необычный');
        $item5->setPrice(300);
        
        $em->persist($item1);
        $em->persist($item2);
        $em->persist($item3);
        $em->persist($item4);
        $em->persist($item5);
        $em->flush();

        $inventory1 = new Inventory();
        $inventory2 = new Inventory();
        $inventory3 = new Inventory();
        
        $em->persist($inventory1);
        $em->persist($inventory2);
        $em->persist($inventory3);
        $em->flush();

        return new Response('Игровые данные успешно добавлены!');
    }
}