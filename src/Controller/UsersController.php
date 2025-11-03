<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Auth\DefaultPasswordHasher;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{

    public function beforeFilter(\Cake\Event\EventInterface $event): void
{
    parent::beforeFilter($event);
    // Configure the login action to not require authentication, preventing
    // the infinite redirect loop issue
    $this->Authentication->addUnauthenticatedActions(['login','signup']);
}

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Users->find()
            ->contain(['Volunteers']);
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    public function register()
{
    $user = $this->Users->newEmptyEntity();

    if ($this->request->is('post')) {
        $user = $this->Users->patchEntity($user, $this->request->getData());
        if ($this->Users->save($user)) {
            $this->Flash->success(__('Registration successful. You can now login.'));
            return $this->redirect(['action' => 'login']);
        }
        $this->Flash->error(__('Unable to register. Please check the form.'));
    }

    $this->set(compact('user'));
}


public function login()
{
    $this->request->allowMethod(['get', 'post']);
    $result = $this->Authentication->getResult();

    // Debug the authentication result
    if ($result !== null) {
        echo '<pre>'; 
        print_r($result); 
        echo '</pre>';
    }

    if ($result && $result->isValid()) {
        $redirect = $this->request->getQuery('redirect', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $this->Flash->success(__('Login successful'));
        return $this->redirect($redirect);
    }

    if ($this->request->is('post') && (!$result || !$result->isValid())) {
        $data = $this->request->getData();
        echo '<pre>Login attempt: '; 
        print_r($data); 
        echo '</pre>';
        $this->Flash->error(__('Invalid username or password'));
    }
}



public function signup()
    {
        $user = $this->Users->newEmptyEntity();

    if ($this->request->is('post')) {
        $data = $this->request->getData();
        $data['role'] = 'user'; // set default role

        $user = $this->Users->patchEntity($user, $data);

        if ($this->Users->save($user)) {
            $this->Flash->success(__('Account created successfully.'));
            return $this->redirect(['action' => 'login']);
        }
        $this->Flash->error(__('Unable to create account. Please check errors.'));
        debug($user->getErrors()); // For debugging validation issues
    }

    $this->set(compact('user'));
    }


    public function logout()
    {
        $this->Authentication->logout();
        return $this->redirect(['action' => 'login']);
    }

    public function add() // signup
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success('User created successfully');
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error('Unable to create user');
        }
        $this->set(compact('user'));
    }


    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: ['Volunteers']);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    // public function add()
    // {
    //     $user = $this->Users->newEmptyEntity();
    //     if ($this->request->is('post')) {
    //         $user = $this->Users->patchEntity($user, $this->request->getData());
    //         if ($this->Users->save($user)) {
    //             $this->Flash->success(__('The user has been saved.'));

    //             return $this->redirect(['action' => 'index']);
    //         }
    //         $this->Flash->error(__('The user could not be saved. Please, try again.'));
    //     }
    //     $volunteers = $this->Users->Volunteers->find('list', limit: 200)->all();
    //     $this->set(compact('user', 'volunteers'));
    // }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $volunteers = $this->Users->Volunteers->find('list', limit: 200)->all();
        $this->set(compact('user', 'volunteers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
