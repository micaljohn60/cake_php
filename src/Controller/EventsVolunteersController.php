<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * EventsVolunteers Controller
 *
 * @property \App\Model\Table\EventsVolunteersTable $EventsVolunteers
 */
class EventsVolunteersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->EventsVolunteers->find()
            ->contain(['Events', 'Volunteers']);
        $eventsVolunteers = $this->paginate($query);

        $this->set(compact('eventsVolunteers'));
    }

    /**
     * View method
     *
     * @param string|null $id Events Volunteer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $eventsVolunteer = $this->EventsVolunteers->get($id, contain: ['Events', 'Volunteers']);
        $this->set(compact('eventsVolunteer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventsVolunteer = $this->EventsVolunteers->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventsVolunteer = $this->EventsVolunteers->patchEntity($eventsVolunteer, $this->request->getData());
            if ($this->EventsVolunteers->save($eventsVolunteer)) {
                $this->Flash->success(__('The events volunteer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The events volunteer could not be saved. Please, try again.'));
        }
        $events = $this->EventsVolunteers->Events->find('list', limit: 200)->all();
        $volunteers = $this->EventsVolunteers->Volunteers->find('list', limit: 200)->all();
        $this->set(compact('eventsVolunteer', 'events', 'volunteers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Events Volunteer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $eventsVolunteer = $this->EventsVolunteers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventsVolunteer = $this->EventsVolunteers->patchEntity($eventsVolunteer, $this->request->getData());
            if ($this->EventsVolunteers->save($eventsVolunteer)) {
                $this->Flash->success(__('The events volunteer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The events volunteer could not be saved. Please, try again.'));
        }
        $events = $this->EventsVolunteers->Events->find('list', limit: 200)->all();
        $volunteers = $this->EventsVolunteers->Volunteers->find('list', limit: 200)->all();
        $this->set(compact('eventsVolunteer', 'events', 'volunteers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Events Volunteer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $eventsVolunteer = $this->EventsVolunteers->get($id);
        if ($this->EventsVolunteers->delete($eventsVolunteer)) {
            $this->Flash->success(__('The events volunteer has been deleted.'));
        } else {
            $this->Flash->error(__('The events volunteer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
