<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Workflow\Event\CompletedEvent;

class WorkflowMissionSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly HubInterface $hub)
    {
    }


    public function onWorkflowMissionCompletedDelivery($event): void
    {
        $update = new Update(
            'https://truck26.it/admin/mission/managment',
            json_encode([
                'id' => $event->getSubject()->getId(),
                'transition' => $event->getTransition()->getName(),

            ])
        );

        $this->hub->publish($update);

        /*sprintf('Blog post (id: "%s") performed transition "%s" from "%s" to "%s"',
            $event->getSubject()->getId(),
            $event->getTransition()->getName(),
            implode(', ', array_keys($event->getMarking()->getPlaces())),
            implode(', ', $event->getTransition()->getTos())
        );*/
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CompletedEvent::getName('mission', 'delivery') => 'onWorkflowMissionCompletedDelivery',
            CompletedEvent::getName('mission', 'pickup') => 'onWorkflowMissionCompletedDelivery',
        ];
    }
}
