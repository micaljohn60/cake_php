<?php
declare(strict_types=1);

namespace App\Controller;


/**
 * Volunteers Controller
 *
 * @property \App\Model\Table\VolunteersTable $Volunteers
 */
class VolunteersController extends AppController
{



    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Volunteers->find();
        $volunteers = $this->paginate($query);

        $this->set(compact('volunteers'));
    }

    /**
     * View method
     *
     * @param string|null $id Volunteer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $volunteer = $this->Volunteers->get($id, contain: ['Events', 'Users']);
        $this->set(compact('volunteer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
 public function add()
{
    $volunteer = $this->Volunteers->newEmptyEntity();

    if ($this->request->is('post')) {
        $data = $this->request->getData();

        // Handle documents upload
        if (!empty($data['documents']) && $data['documents']->getClientFilename() !== '') {
            $documents = $data['documents'];
            $docName = time() . '_' . $documents->getClientFilename();

            // Ensure folder exists
            $uploadPath = WWW_ROOT . 'files' . DS . 'volunteers' . DS;
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $documents->moveTo($uploadPath . $docName);
            $data['documents'] = $docName; // Save filename in DB
        } else {
            unset($data['documents']); // avoid validation error
        }

        // Handle profile picture upload similarly
        if (!empty($data['profile_picture']) && $data['profile_picture']->getClientFilename() !== '') {
            $profile = $data['profile_picture'];
            $picName = time() . '_' . $profile->getClientFilename();

            $uploadPath = WWW_ROOT . 'files' . DS . 'volunteers' . DS;
            $profile->moveTo($uploadPath . $picName);
            $data['profile_picture'] = $picName;
        } else {
            unset($data['profile_picture']);
        }

        $volunteer = $this->Volunteers->patchEntity($volunteer, $data);
        if ($this->Volunteers->save($volunteer)) {
            $this->Flash->success(__('The volunteer has been saved.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->Flash->error(__('The volunteer could not be saved. Please, try again.'));
    }

    $this->set(compact('volunteer'));
}



    /**
     * Edit method
     *
     * @param string|null $id Volunteer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $volunteer = $this->Volunteers->get($id, contain: ['Events']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $volunteer = $this->Volunteers->patchEntity($volunteer, $this->request->getData());
            if ($this->Volunteers->save($volunteer)) {
                $this->Flash->success(__('The volunteer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The volunteer could not be saved. Please, try again.'));
        }
        $events = $this->Volunteers->Events->find('list', limit: 200)->all();
        $this->set(compact('volunteer', 'events'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Volunteer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $volunteer = $this->Volunteers->get($id);
        if ($this->Volunteers->delete($volunteer)) {
            $this->Flash->success(__('The volunteer has been deleted.'));
        } else {
            $this->Flash->error(__('The volunteer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
