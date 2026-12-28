<?php

namespace App\Enums;

enum PermissionName: string
{
    case StudentsView = 'students.view';
    case StudentsCreate = 'students.create';
    case StudentsUpdate = 'students.update';
    case StudentsDelete = 'students.delete';
    case TeachersView = 'teachers.view';
    case TeachersManage = 'teachers.manage';
    case AttendanceManage = 'attendance.manage';
    case AttendanceView = 'attendance.view';
    case ExamsManage = 'exams.manage';
    case ResultsManage = 'results.manage';
    case FeesManage = 'fees.manage';
    case PaymentsView = 'payments.view';
    case ReportsView = 'reports.view';
    case UsersManage = 'users.manage';
    case SettingsManage = 'settings.manage';
    case AuditLogsView = 'audit-logs.view';
}
