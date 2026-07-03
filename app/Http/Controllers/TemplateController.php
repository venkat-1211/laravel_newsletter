<?php

namespace App\Http\Controllers;

use App\Models\Body;
use App\Models\Footer;
use App\Models\Header;
use App\Models\Layout;
use App\Models\Sidebar;
use App\Models\User;
use App\Repositories\Interfaces\BodyRepositoryInterface;
use App\Repositories\Interfaces\CommonRepositoryInterface;
use App\Repositories\Interfaces\FileRepositoryInterface;
use App\Repositories\Interfaces\FooterRepositoryInterface;
use App\Repositories\Interfaces\HeaderRepositoryInterface;
use App\Repositories\Interfaces\LayoutRepositoryInterface;
use App\Repositories\Interfaces\SidebarRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    protected $userRepository;

    protected $layoutRepository;

    protected $fileRepository;

    protected $headerRepository;

    protected $bodyRepository;

    protected $footerRepository;

    protected $sidebarRepository;

    protected $commonRepository;

    public function __construct(UserRepositoryInterface $userRepository, LayoutRepositoryInterface $layoutRepository, FileRepositoryInterface $fileRepository, HeaderRepositoryInterface $headerRepository, BodyRepositoryInterface $bodyRepository, FooterRepositoryInterface $footerRepository, SidebarRepositoryInterface $sidebarRepository, CommonRepositoryInterface $commonRepository)
    {
        $this->userRepository = $userRepository;
        $this->layoutRepository = $layoutRepository;
        $this->fileRepository = $fileRepository;
        $this->headerRepository = $headerRepository;
        $this->bodyRepository = $bodyRepository;
        $this->footerRepository = $footerRepository;
        $this->sidebarRepository = $sidebarRepository;
        $this->commonRepository = $commonRepository;
    }

    public function index(Request $request)
    {

        // test
        // $user = auth()->user();
        // $users = User::all();
        // // $email = data_get($user, 'profile.contact.email');
        // $email = data_get($users, '*.test', 'no test found');
        // dd($email);
        // dd(str(auth()->user()->name)->slug()->value());
        // return User::first()->dd();
        // $email = "user2@gmail.com";
        // $user = User::where('email', $email)->firstOr(fn() =>
        //     User::create([
        //         'name' => 'Venkatesh',
        //         'email' => $email,
        //         'password' => bcrypt('12345678'),
        //     ])
        // );
        // dd($user);
        // $user = User::firstWhere('email', $email);
        // dd($user);
        // dd(User::whereEmail($email)->exists());
        // dd($request->has('test'));
        // dd($request->filled('test'));
        // $settings = User::pluck('email', 'name');
        // dd($settings);
        // $user = User::find(5);
        // abort_unless($user, 404);
        // dd(url()->to('/fgdfgddfkl'));
        // $email = User::value('email');
        // dd($email);
        // dd(User::whereTestField(1)->get());
        // test end
        // fetch superadmin user id
        $superAdminId = $this->userRepository->superAdminId();

        $layouts = $this->layoutRepository->superAdminLayouts($superAdminId);

        return view('pages.template', compact('layouts'));
    }

    public function store(Request $request)
    {
        // check web submit or ajax submit
        if ($request->saveType == 'web') {

            // Get HTML content
            $htmlContent = $request->editor_content;
            // Extract Header, Sidebar, Body, and Footer
            $finalExtract = $this->commonRepository->extractHeaderSidebarBodyFooter($htmlContent);
            $header = $finalExtract['header'];
            $sidebar = $finalExtract['sidebar'];
            $body = $finalExtract['body'];
            $footer = $finalExtract['footer'];

        } else {
            $header = $request->header ?? 'Enter Header Here';
            $sidebar = $request->sidebar ?? [];

            // Ensure the value is always an array
            $sidebarItems = is_array($sidebar) ? $sidebar : json_decode($sidebar, true);

            $htmlSidebar = '';

            // Check if the array is valid and not empty
            if (is_array($sidebarItems) && ! empty($sidebarItems)) {
                foreach ($sidebarItems as $item) {
                    $htmlSidebar .= "<li class=\"list-group-item\">{$item}</li>\n";
                }
            } else {
                $htmlSidebar = '<li class="list-group-item">No Sidebar Items</li>';
            }

            $sidebar = $htmlSidebar;

            $body = $request->body ?? '';
            // Ensure the value is always an array
            $bodyItems = is_array($body) ? $body : json_decode($body, true);

            $htmlBody = '';

            // Check if the array is valid and not empty
            if (is_array($bodyItems) && ! empty($bodyItems)) {
                foreach ($bodyItems as $item) {
                    $htmlBody .= "<li class=\"list-group-item\">{$item}</li>\n";
                }
            } else {
                $htmlBody = '<li class="list-group-item">No Sidebar Items</li>';
            }

            $body = $htmlBody;

            $footer = $request->footer ?? 'Enter Footer Here';
        }

        // fetch Layout
        $layout = $this->layoutRepository->find($request->layoutId);

        // Create Layout
        $status = (isset($request->saveType) && $request->saveType == 'web') ? 1 : 0;

        // alraedy exist check
        $existingTemplate = isset($request->existingLayoutId) ? $this->layoutRepository->find($request->existingLayoutId) : null;
        if ($existingTemplate) {

            // Layout update
            $existingTemplate->update([
                'name' => $existingTemplate->name,
                'status' => $status,
            ]);

            // // Handle Logo File Upload
            $logoFileName = $this->fileRepository->headerLogoUpload($request);

            $existingTemplateHeader = $this->headerRepository->parentFind($existingTemplate->id);
            $header_bg_color = ($request->header_background_color);
            // header update
            $this->headerRepository->parentFind($existingTemplate->id)->update([
                'layout_id' => $existingTemplate->id,
                'text_position' => $existingTemplateHeader->text_position,
                'text_value' => $header,
                'logo_position' => $existingTemplateHeader->logo_position,
                'logo_name' => $logoFileName,
                'styles' => [
                    'background-color' => $header_bg_color,
                ],
            ]);

            $existingTemplateSidebar = $this->sidebarRepository->parentFind($existingTemplate->id);
            // sidebar update
            $this->sidebarRepository->parentFind($existingTemplate->id)->update([
                'layout_id' => $existingTemplate->id,
                'position' => $existingTemplateSidebar->position,
                'content' => $sidebar,
            ]);

            $existingTemplateBody = $this->bodyRepository->parentFind($existingTemplate->id);

            // body update
            $this->bodyRepository->parentFind($existingTemplate->id)->update([
                'layout_id' => $existingTemplate->id,
                'position' => $existingTemplateBody->position,
                'content' => $body,
            ]);

            // footer update
            $this->footerRepository->parentFind($existingTemplate->id)->update([
                'layout_id' => $existingTemplate->id,
                'text' => $footer,
            ]);

            $template_id = $existingTemplate->id;
        }

        if (empty($request->existingLayoutId) && $request->existingLayoutId == null) {
            $template = $this->layoutRepository->store([
                'user_id' => auth()->user()->id,
                'name' => $layout->name,
                'status' => $status,
            ]);

            // Handle Logo File Upload
            $logoFileName = $this->fileRepository->headerLogoUpload($request);

            // Fetch Header Data
            $headerData = $this->headerRepository->parentFind($layout->id);

            // Header
            $this->headerRepository->store([
                'layout_id' => $template->id,
                'text_position' => $headerData->text_position,
                'text_value' => $header ?? 'Enter Header Text',
                'logo_position' => $headerData->logo_position,
                'logo_name' => $logoFileName ?? $headerData->logo_name,
                'styles' => [
                    'background-color' => $request->header_background_color,
                ],
            ]);

            // Fetch Sidebar Data
            $sidebarData = $this->sidebarRepository->parentFind($layout->id);

            // Sidebar
            $this->sidebarRepository->store([
                'layout_id' => $template->id,
                'position' => $sidebarData->position,
                'content' => $sidebar ?? 'Enter Sidebar Content',
            ]);

            // Fetch Body Data
            $bodyData = $this->bodyRepository->parentFind($layout->id);

            // Body

            $this->bodyRepository->store([
                'layout_id' => $template->id,
                'position' => $bodyData->position,
                'content' => $body ?? 'Enter Body Content',
            ]);

            // Fetch Footer Data
            $footerData = $this->footerRepository->parentFind($layout->id);

            // Footer
            $this->footerRepository->store([
                'layout_id' => $template->id,
                'text' => $footer ?? 'Enter Footer Text',
            ]);

            $template_id = $template->id;
        }

        if ($request->saveType == 'web') {
            return redirect()->route('my-templates')->with('success', 'Template Added successfully!');
        } else {
            return response()->json(['success' => true, 'existingLayoutId' => isset($template_id) ? $template_id : null]);
        }

    }

    public function myTemplates()
    {
        $layouts = $this->layoutRepository->ownLayouts(auth()->user()->id);

        return view('pages.my-templates', compact('layouts'));
    }

    public function myDrafts()
    {
        $layouts = $this->layoutRepository->ownDrafts(auth()->user()->id);

        return view('pages.my-drafts', compact('layouts'));
    }

    public function destroy($id)
    {
        $layout = $this->layoutRepository->find($id);
        $layout->delete();

        return redirect()->back()->with('success', 'Template deleted successfully!');
    }

    public function show($id)
    {
        $layout = $this->layoutRepository->find($id);

        return view('pages.full-page-template', compact('layout'));
    }
}
