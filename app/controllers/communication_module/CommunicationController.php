<?php

class CommunicationController extends Controller
{
    public function UserMessages(): void
    {
        // Adjust the view helper function to match your project's view-loading convention:
        $this->render('communication_module/user_messages', 'member-layout');
    }
    public function showMemberMessageScreen(): void
    {
        $this->render('communication_module/Member_withPT_messages', 'member-layout');
    }
    public function chatMarcus()
    {
        $name = 'Coach Marcus';
        $role = 'PERSONAL INSTRUCTOR';
        $avatar = '/uploads/profiles/profile_1.jpg';
        $profile_url = '/member/instructors/marcus';
        $user_name = $_SESSION['user_name'] ?? 'Member';
        $messages = [
            ['type' => 'incoming', 'text' => "That's totally normal! DOMS usually peaks around 24–48 hours post–workout.", 'time' => '10:48 AM'],
            ['type' => 'incoming', 'text' => 'Make sure to hydrate well today and try to get in some light movement. Active recovery is key.', 'time' => '10:48 AM'],
            ['type' => 'outgoing', 'text' => "Thanks! I'll do that routine on my lunch break.", 'time' => '10:52 AM'],
            ['type' => 'outgoing', 'text' => 'Are we still on for Thursday at 6 AM?', 'time' => '10:52 AM']
        ];
        $this->render('communication_module/chat_conversation', 'member-layout', compact('name', 'role', 'avatar', 'profile_url', 'messages', 'user_name'));
    }
    public function chatSarah()
    {
        $name = 'Sarah Miller';
        $role = 'NUTRITIONIST';
        $avatar = '/uploads/profiles/profile_2.jpg';
        $profile_url = '/member/instructors/sarah';
        $user_name = $_SESSION['user_name'] ?? 'Member';
        $messages = [
            ['type' => 'incoming', 'text' => "Hey! How is your protein intake looking this week?", 'time' => 'Yesterday'],
            ['type' => 'incoming', 'text' => "Don't forget to track your hydration targets today.", 'time' => 'Yesterday'],
            ['type' => 'outgoing', 'text' => 'Hit 140g yesterday, feeling much more energetic!', 'time' => '8:15 AM'],
            ['type' => 'incoming', 'text' => 'Awesome work! Keep that momentum going through the weekend.', 'time' => '8:20 AM'],
            ['type' => 'outgoing', 'text' => 'Will do! Should I adjust carbs on Saturday?', 'time' => '9:00 AM'],
            ['type' => 'incoming', 'text' => 'Keep them moderate if you plan on doing high intensity training.', 'time' => '9:15 AM'],
        ];
        $this->render('communication_module/chat_conversation', 'member-layout', compact('name', 'role', 'avatar', 'profile_url', 'messages', 'user_name'));
    }

    public function chatSupport()
    {
        $name = 'FitnessHub Support Desk';
        $role = 'CUSTOMER SUPPORT';
        $avatar = '/uploads/Communication/SupportTeam.png';
        $profile_url = null;
        $user_name = $_SESSION['user_name'] ?? 'Member';
        $messages = [
            ['type' => 'incoming', 'text' => 'Welcome to FitnessHub! Let us know if you need any assistance getting started.', 'time' => 'Sep 24'],
            ['type' => 'outgoing', 'text' => 'Could you help me change my default subscription payment method?', 'time' => 'Sep 24'],
            ['type' => 'incoming', 'text' => 'Certainly, head over to your Account > Payment settings to update your card.', 'time' => 'Sep 24']
        ];
        $this->render('communication_module/chat_conversation', 'member-layout', compact('name', 'role', 'avatar', 'profile_url', 'messages', 'user_name'));
    }
    public function chatElena()
    {
        $name = 'Coach Elena';
        $role = 'MEAL PLAN INSTRUCTOR';
        $avatar = '/uploads/profiles/profile_5.jpg';
        $profile_url = '/member/instructors/elena';
        $user_name = $_SESSION['user_name'] ?? 'Member';

        $messages = [
            ['type' => 'incoming', 'text' => "Hi there! I reviewed your progress log from this past week.", 'time' => 'Yesterday'],
            ['type' => 'incoming', 'text' => "I've updated your macros for the week to keep you energized for your sessions.", 'time' => 'Yesterday'],
            ['type' => 'outgoing', 'text' => "Thanks Elena! Should I still keep carbs lower on rest days?", 'time' => '8:20 AM'],
            ['type' => 'incoming', 'text' => "Yes, slightly lower on rest days, but keep protein steady.", 'time' => '9:05 AM']
        ];

        $this->render('communication_module/chat_conversation', 'member-layout', compact('name', 'role', 'avatar', 'profile_url', 'messages', 'user_name'));
    }

    public function profileMarcus()
    {
        $instructor = [
            'name' => 'Coach Marcus',
            'title' => 'Senior Fitness Instructor',
            'experience' => '8 years experience',
            'avatar' => '/uploads/profiles/profile_1.jpg',
            'chat_route' => '/member/messages/marcus',
            'tags' => [
                ['name' => 'Yoga', 'color' => 'tag-purple'],
                ['name' => 'Strength Training', 'color' => 'tag-orange'],
                ['name' => 'Cardio', 'color' => 'tag-pink'],
                ['name' => 'Personal Training', 'color' => 'tag-blue'],
                ['name' => 'HIIT', 'color' => 'tag-green']
            ],
            'stats' => ['exp_years' => '8', 'years_with_us' => '3', 'clients' => '120+'],
            'about_paragraphs' => [
                "Marcus began his fitness journey as a competitive athlete and quickly discovered a passion for helping others unlock their physical potential. With over eight years of hands-on experience spanning group classes and one-on-one coaching, he blends evidence-based programming with mindfulness principles.",
                "His coaching philosophy centers on sustainable progress — he believes that consistency, proper form, and enjoying the process matter far more than short-term intensity. Whether you're stepping into the gym for the first time or chasing a personal record, Marcus meets you exactly where you are."
            ],
            'certification' => 'Certified Personal Trainer (CPT)'
        ];
        $this->render('communication_module/instructor_profile_view', 'member-layout', compact('instructor'));
    }

    public function profileSarah()
    {
        $instructor = [
            'name' => 'Sarah Miller',
            'title' => 'Clinical Nutritionist & Trainer',
            'experience' => '6 years experience',
            'avatar' => '/uploads/profiles/profile_2.jpg',
            'chat_route' => '/member/messages/sarah',
            'tags' => [
                ['name' => 'Diet Planning', 'color' => 'tag-green'],
                ['name' => 'Strength Training', 'color' => 'tag-orange'],
                ['name' => 'Cardio', 'color' => 'tag-pink']
            ],
            'stats' => ['exp_years' => '6', 'years_with_us' => '2', 'clients' => '95+'],
            'about_paragraphs' => [
                "Sarah specializes in evidence-based metabolic health and custom nutritional protocols to support high-performance training goals."
            ],
            'certification' => 'Registered Dietitian & CPT'
        ];
        $this->render('communication_module/instructor_profile_view', 'member-layout', compact('instructor'));
    }

    public function profileKavindu()
    {
        $instructor = [
            'name' => 'Kavindu Perera',
            'title' => 'Clinical Nutritionist & Trainer',
            'experience' => '6 years experience',
            'avatar' => '/uploads/profiles/profile_3.jpg',
            'chat_route' => '/member/messages/sarah',
            'tags' => [
                ['name' => 'Diet Planning', 'color' => 'tag-green'],
                ['name' => 'Strength Training', 'color' => 'tag-orange'],
                ['name' => 'Cardio', 'color' => 'tag-pink']
            ],
            'stats' => ['exp_years' => '6', 'years_with_us' => '2', 'clients' => '95+'],
            'about_paragraphs' => [
                "Sarah specializes in evidence-based metabolic health and custom nutritional protocols to support high-performance training goals."
            ],
            'certification' => 'Registered Dietitian & CPT'
        ];
        $this->render('communication_module/instructor_profile_view', 'member-layout', compact('instructor'));
    }

    // 1. Non-PT Member Message Overview
    public function NonPTMessages()
    {
        $this->render('communication_module/NonPT_messages', 'member-layout');
    }

    // 3. Coach Elena's Profile Screen (reusing instructor_profile.php)
    public function profileElena()
    {
        $instructor = [
            'name' => 'Elena Rostova',
            'title' => 'Certified Nutrition & Meal Plan Specialist',
            'experience' => '6 years experience',
            'avatar' => '/uploads/profiles/profile_5.jpg',
            'chat_route' => '/member/messages/elena',
            'tags' => [
                ['name' => 'Meal Planning', 'color' => 'tag-green'],
                ['name' => 'Sports Nutrition', 'color' => 'tag-orange'],
                ['name' => 'Habit Coaching', 'color' => 'tag-blue'],
                ['name' => 'Weight Management', 'color' => 'tag-purple']
            ],
            'stats' => ['exp_years' => '6', 'years_with_us' => '2', 'clients' => '95+'],
            'about_paragraphs' => [
                "Elena specializes in evidence-based metabolic health and custom nutritional protocols to support high-performance training goals.",
                "She believes in sustainable, enjoyable eating habits rather than restrictive dieting, ensuring you fuel your workouts while still hitting your body composition targets."
            ],
            'certification' => 'Precision Nutrition Level 2 (Pn2) & Registered Dietitian'
        ];

        $this->render('communication_module/instructor_profile_view', 'member-layout', compact('instructor'));
    }

    public function availableInstructors()
    {
        $instructors = [
            [
                'name' => 'Coach Marcus',
                'title' => 'Personal Instructor',
                'experience' => '8 years exp',
                'avatar' => '/uploads/profiles/profile_1.jpg',
                'profile_url' => '/member/instructors/marcus',
                'chat_url' => '/member/messages/marcus',
                'tags' => ['Strength Training', 'Personal Training', 'HIIT']
            ],
            [
                'name' => 'Sarah Miller',
                'title' => 'Clinical Nutritionist & Trainer',
                'experience' => '6 years exp',
                'avatar' => '/uploads/profiles/profile_2.jpg',
                'profile_url' => '/member/instructors/sarah',
                'chat_url' => '/member/messages/sarah',
                'tags' => ['Meal Planning', 'Habit Coaching', 'Weight Loss']
            ],
            [
                'name' => 'Kavindu Perera',
                'title' => 'Senior Fitness Instructor',
                'experience' => '8 years exp',
                'avatar' => '/uploads/profiles/profile_3.jpg',
                'profile_url' => '/member/instructors/kavindu',
                'chat_url' => '/member/messages/marcus', // links to active chat
                'tags' => ['Yoga', 'Cardio', 'Mobility']
            ]
        ];

        $this->render('communication_module/available_instructors', 'member-layout', compact('instructors'));
    }

    public function EmptySupportTickets()
    {
        $this->render('communication_module/empty_user_submit_ticket', 'member-layout');
    }

    public function userTicketForm()
    {
        $this->render('communication_module/user_ticketForm', 'member-layout');
    }

    public function UserSupportTickets()
    {
        $this->render('communication_module/user_submit_ticket', 'member-layout', [
            'submitted' => isset($_GET['submitted']),
        ]);
    }

    // POST /member/support — tickets aren't stored yet; confirm and show the ticket list
    public function submitSupportTicket(): void
    {
        $this->redirect('/member/support?submitted=1');
    }
    public function InstructorTickets()
    {
        $user_name = 'Instructor';
        $data = [
            'user_name' => $user_name
        ];

        // Pass $data or compact('user_name') depending on your Base Controller's render method
        $this->render('communication_module/instructor_ticket', 'staff-layout', $data);
    }
    public function InstructorMessages(): void
    {
        $this->render('communication_module/instructor_messages', 'staff-layout', [
            'currentUserId' => (int) $_SESSION['user_id'],
            'pageTitle'     => 'Messages',
        ]);
    }

    public function showMemberMessageScreen(): void
    {
        $this->render('communication_module/Member_withPT_messages', 'member-layout', [
            'currentUserId' => (int) $_SESSION['user_id'],
            'pageTitle'     => 'Messages',
        ]);
    }

    // --- Messaging API (JSON) ---
    // Every route below requires `manage_messages`, so the router has already
    // confirmed there is a logged-in user before these run.

    private ?Message $messageModel = null;

    private function messages(): Message
    {
        return $this->messageModel ??= new Message();
    }

    private function currentUserId(): int
    {
        return (int) $_SESSION['user_id'];
    }

    /** Reads a JSON request body, falling back to regular form POST data. */
    private function body(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) ? $data : $_POST;
    }

    private function respond(bool $success, $data = null, ?string $error = null, int $status = 200): void
    {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code($success ? 200 : ($status === 200 ? 400 : $status));
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'data' => $data, 'error' => $error]);
        exit;
    }

    // GET /api/messages/conversations  (READ: sidebar list with unread counts)
    public function listConversations(): void
    {
        $userId = $this->currentUserId();

        try {
            $this->respond(true, [
                'conversations' => $this->messages()->conversations($userId),
                'unread_total'  => $this->messages()->unreadTotal($userId),
            ]);
        } catch (Throwable $e) {
            $this->respond(false, null, 'Could not load conversations', 500);
        }
    }

    // GET /api/messages?contact_id=16  (READ: one thread)
    public function listMessages(): void
    {
        $contactId = (int) ($_GET['contact_id'] ?? 0);
        if ($contactId <= 0) {
            $this->respond(false, null, 'contact_id is required');
        }

        try {
            $this->respond(true, $this->messages()->thread($this->currentUserId(), $contactId));
        } catch (Throwable $e) {
            $this->respond(false, null, 'Could not load messages', 500);
        }
    }

    // POST /api/messages/read  body: { "contact_id": 16 }  (UPDATE: mark thread read)
    public function markRead(): void
    {
        $contactId = (int) ($this->body()['contact_id'] ?? 0);
        if ($contactId <= 0) {
            $this->respond(false, null, 'contact_id is required');
        }

        try {
            $userId = $this->currentUserId();
            $updated = $this->messages()->markThreadRead($userId, $contactId);
            $this->respond(true, [
                'marked_read'  => $updated,
                'unread_total' => $this->messages()->unreadTotal($userId),
            ]);
        } catch (Throwable $e) {
            $this->respond(false, null, 'Could not update read status', 500);
        }
    }

    // POST /api/messages/send  body: { "receiver_id": 16, "message": "hi" }  (CREATE)
    public function send(): void
    {
        $input      = $this->body();
        $receiverId = (int) ($input['receiver_id'] ?? 0);
        $text       = trim((string) ($input['message'] ?? ''));

        if ($receiverId <= 0 || $text === '') {
            $this->respond(false, null, 'receiver_id and message are required');
        }
        if (mb_strlen($text) > 2000) {
            $this->respond(false, null, 'Message is too long (2000 characters max)');
        }

        try {
            $userId = $this->currentUserId();
            if (!$this->messages()->canMessage($userId, $receiverId)) {
                $this->respond(false, null, 'You can only message your own clients', 403);
            }
            $this->respond(true, $this->messages()->create($userId, $receiverId, $text));
        } catch (Throwable $e) {
            $this->respond(false, null, 'Could not send message', 500);
        }
    }

    // POST /api/messages/delete  body: { "id": 12 }  (DELETE: own messages only)
    public function delete(): void
    {
        $id = (int) ($this->body()['id'] ?? 0);
        if ($id <= 0) {
            $this->respond(false, null, 'id is required');
        }

        try {
            $deleted = $this->messages()->deleteOwn($id, $this->currentUserId());
        } catch (Throwable $e) {
            $this->respond(false, null, 'Could not delete message', 500);
        }

        if (!$deleted) {
            $this->respond(false, null, 'Message not found, or you are not the sender', 404);
        }
        $this->respond(true, ['deleted_id' => $id]);
    }

    public function profileNisal()
    {
        $this->render('communication_module/member_profile_view', 'staff-layout');
    }

    public function AdminTickets()
    {
        $this->render('communication_module/admin_tickets', 'staff-layout');
    }

    public function AdminTicketDetails()
    {
        $this->render('communication_module/admin_tickets_details', 'staff-layout');
    }

    public function ManagerTickets()
    {
        $this->render('communication_module/manager_tickets', 'staff-layout');
    }
}
