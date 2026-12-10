<?php

namespace App\Enums;

enum PortalPermission: string
{
    case ViewFaculty = 'faculty.view';
    case CreateFaculty = 'faculty.create';
    case UpdateFaculty = 'faculty.update';
    case ChangeFacultyStatus = 'faculty.status';
    case DeleteFaculty = 'faculty.delete';
    case RestoreFaculty = 'faculty.restore';
    case ExportFaculty = 'faculty.export';
    case ManageAcademicAreas = 'areas.manage';
}
