<?php

namespace App\Workflow\Transition;

class MissionTransition
{
    public const string MISSION_ASSIGN = 'assign';
    public const string MISSION_UNASSIGN = 'unassign';
    public const string MISSION_PICKUP = 'pickup';
    public const string MISSION_SUSPEND = 'suspend';
    public const string MISSION_EXPRESS_LOAD = 'express_load';
    public const string MISSION_LOAD = 'load';
    public const string MISSION_UNLOAD = 'unload';
    public const string MISSION_DELIVERY = 'delivery';

}
