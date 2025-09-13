<?php

namespace Croogo\Core\Controller\Admin;

use Cake\I18n\I18n;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;

I18n::setLocale('jp_JP');

class AchievementController extends AppController
{

    public function initialize()
    {
        parent::initialize();
    }

    public function index() {}

    public function employeeAchievement()
    {
        if ($this->request->is('post')) {
            $request_data = $this->request->getData();
            $where['user_id'] = $request_data['user_id'];
            $employee = TableRegistry::getTableLocator()->get('employee');
            $employees = $employee->find()
                ->enableAutoFields(true)
                ->enableHydration(false)
                ->where($where)
                ->order(['sort_id' => 'ASC'])
                ->select([
                    'designation_name' => "s.name",
                ])
                ->join([
                    's' => [
                        'table' => 'employees_designation',
                        'type' => 'INNER',
                        'conditions' => [
                            'id = employee.employees_designation_id'
                        ]
                    ]
                ])->toArray();
            $head['name'] = 'Employee Name: ' . $employees[0]['name'];

            if ($request_data['date_from'] && !$request_data['date_to']) {
                $where['date >='] = $request_data['date_from'] . ' 00:00:00';
                $where['date <='] = $request_data['date_from'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_from'];
            } else if ($request_data['date_to'] && !$request_data['date_from']) {
                $where['date >='] = $request_data['date_to'] . ' 00:00:00';
                $where['date <='] = $request_data['date_to'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_to'];
            } else if ($request_data['date_to'] && $request_data['date_from']) {
                $where['date >='] = $request_data['date_from'] . ' 00:00:00';
                $where['date <='] = $request_data['date_to'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_from'] . ' To ' . $request_data['date_to'];
            } else {
                $head['date'] = 'Date: Alltime';
            }

            $scms_achievement = TableRegistry::getTableLocator()->get('scms_achievement');
            $achievements = $scms_achievement
                ->find()
                ->where($where)
                ->enableAutoFields(true)
                ->enableHydration(false)
                ->select([
                    'achievement_type_name' => 'scms_achievement_type.name',
                    'type_name' => 'scms_achievement_type.type_name',
                ])
                ->join([
                    'scms_achievement_type' => [
                        'table' => 'scms_achievement_type',
                        'type' => 'LEFT',
                        'conditions' => ['scms_achievement.achievement_type_id = scms_achievement_type.achievement_type_id'],
                    ],
                ])
                ->toArray();
            $head['title'] = 'Employee Achievement Report';
            $this->set('achievements', $achievements);
            $this->autoRender = false;
            $this->layout = 'report';
            $this->set('head', $head);
            $this->render('/reports/achievementReport');
        }
        $employee = TableRegistry::getTableLocator()->get('employee');
        $employees = $employee->find()
            ->enableAutoFields(true)
            ->enableHydration(false)
            ->order(['sort_id' => 'ASC'])
            ->select([
                'designation_name' => "s.name",
            ])
            ->join([
                's' => [
                    'table' => 'employees_designation',
                    'type' => 'INNER',
                    'conditions' => [
                        'id = employee.employees_designation_id'
                    ]
                ]
            ])->toArray();
        $this->set('employees', $employees);
    }

    public function addEmployeeAchievement()
    {
        if ($this->request->is('post')) {
            $request_data = $this->request->getData();
            $request_data['created_by'] = $this->Auth->user('id');
            $scms_achievement = TableRegistry::getTableLocator()->get('scms_achievement');
            $query = $scms_achievement->query();
            $query
                ->insert(array_keys($request_data))
                ->values($request_data)
                ->execute();
            //Set Flash
            $this->Flash->success('Achievement Added Successfully', [
                'key' => 'positive',
                'params' => [],
            ]);
            return $this->redirect(['action' => 'employeeAchievement']);
        }
        $scms_achievement_type = TableRegistry::getTableLocator()->get('scms_achievement_type');
        $achievement_types = $scms_achievement_type->find()->where(['type' => 2])->toArray();
        $this->set('achievement_types', $achievement_types);

        $employee = TableRegistry::getTableLocator()->get('employee');
        $employees = $employee->find()
            ->enableAutoFields(true)
            ->enableHydration(false)
            ->order(['sort_id' => 'ASC'])
            ->select([
                'designation_name' => "s.name",
            ])
            ->join([
                's' => [
                    'table' => 'employees_designation',
                    'type' => 'INNER',
                    'conditions' => [
                        'id = employee.employees_designation_id'
                    ]
                ]
            ])->toArray();
        $this->set('employees', $employees);
    }

    public function studentAchievement()
    {
        if ($this->request->is('post')) {
            $request_data = $this->request->getData();
            $where['sid'] = $request_data['sid'];
            $scms_students = TableRegistry::getTableLocator()->get('scms_students');
            $students = $scms_students
                ->find()
                ->where($where)
                ->where(['status' => 1])
                ->enableAutoFields(true)
                ->enableHydration(false)
                ->toArray();
            if (count($students) == 0) {
                $this->Flash->success('No Student Found', [
                    'key' => 'Error',
                    'params' => [],
                ]);
                return $this->redirect(['action' => 'studentAchievement']);
            }
            $head['name'] = 'Student Name: ' . $students[0]['name'];

            if ($request_data['date_from'] && !$request_data['date_to']) {
                $where['date >='] = $request_data['date_from'] . ' 00:00:00';
                $where['date <='] = $request_data['date_from'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_from'];
            } else if ($request_data['date_to'] && !$request_data['date_from']) {
                $where['date >='] = $request_data['date_to'] . ' 00:00:00';
                $where['date <='] = $request_data['date_to'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_to'];
            } else if ($request_data['date_to'] && $request_data['date_from']) {
                $where['date >='] = $request_data['date_from'] . ' 00:00:00';
                $where['date <='] = $request_data['date_to'] . ' 23:59:59';
                $head['date'] = 'Date: ' . $request_data['date_from'] . ' To ' . $request_data['date_to'];
            } else {
                $head['date'] = 'Date: Alltime';
            }

            $scms_achievement = TableRegistry::getTableLocator()->get('scms_achievement');
            $achievements = $scms_achievement
                ->find()
                ->where($where)
                ->enableAutoFields(true)
                ->enableHydration(false)
                ->select([
                    'achievement_type_name' => 'scms_achievement_type.name',
                    'type_name' => 'scms_achievement_type.type_name',
                ])
                ->join([
                    'scms_achievement_type' => [
                        'table' => 'scms_achievement_type',
                        'type' => 'LEFT',
                        'conditions' => ['scms_achievement.achievement_type_id = scms_achievement_type.achievement_type_id'],
                    ],
                ])
                ->toArray();
            $head['title'] = 'Student Achievement Report';
            $this->set('achievements', $achievements);
            $this->autoRender = false;
            $this->layout = 'report';
            $this->set('head', $head);
            $this->render('/reports/achievementReport');
        }
    }

    public function addStudentAchievement()
    {
        if ($this->request->is('post')) {
            $request_data = $this->request->getData();
            $request_data['created_by'] = $this->Auth->user('id');
            $scms_achievement = TableRegistry::getTableLocator()->get('scms_achievement');
            $query = $scms_achievement->query();
            $query
                ->insert(array_keys($request_data))
                ->values($request_data)
                ->execute();
            //Set Flash
            $this->Flash->success('Achievement Added Successfully', [
                'key' => 'positive',
                'params' => [],
            ]);
            return $this->redirect(['action' => 'studentAchievement']);
        }
        $scms_achievement_type = TableRegistry::getTableLocator()->get('scms_achievement_type');
        $achievement_types = $scms_achievement_type->find()->where(['type' => 1])->toArray();
        $this->set('achievement_types', $achievement_types);
    }

    public function studentAchievementType()
    {
        $scms_achievement_type = TableRegistry::getTableLocator()->get('scms_achievement_type');
        $achievement_types = $scms_achievement_type->find()->where(['type' => 1]);
        $paginate = $this->paginate($achievement_types, ['limit' => $this->Paginate_limit]);
        $paginate = $paginate->toArray();
        $this->set('achievement_types', $paginate);
    }

    public function employeeAchievementType()
    {
        $scms_achievement_type = TableRegistry::getTableLocator()->get('scms_achievement_type');
        $achievement_types = $scms_achievement_type->find()->where(['type' => 2]);
        $paginate = $this->paginate($achievement_types, ['limit' => $this->Paginate_limit]);
        $paginate = $paginate->toArray();
        $this->set('achievement_types', $paginate);
    }

    public function addAchievement($type)
    {
        if ($this->request->is('post')) {
            $request_data = $this->request->getData();
            $scms_achievement_type = TableRegistry::getTableLocator()->get('scms_achievement_type');
            $query = $scms_achievement_type->query();
            $query
                ->insert(['name', 'type_name', 'type'])
                ->values($request_data)
                ->execute();
            //Set Flash
            $this->Flash->success('Achievement Type Added Successfully', [
                'key' => 'positive',
                'params' => [],
            ]);
            if ($type == 1) {
                return $this->redirect(['action' => 'studentAchievementType']);
            } else {
                return $this->redirect(['action' => 'employeeAchievementType']);
            }
        }
        $this->set('type', $type);
    }

    public function editAchievement($id) {}
}