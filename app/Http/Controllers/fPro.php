<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Info;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\File;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Models\Comment;
class fPro extends Controller
{
    private function requireUserId(): int
    {
        if (!session()->has('user_id')) {
            abort(401);
        }

        return (int) session('user_id');
    }

    private function sanitizeFileName(string $fileName): string
    {
        // Allow only safe characters; prevents path traversal and odd filesystem names.
        $safe = preg_replace('/[^A-Za-z0-9_-]+/', '_', $fileName);
        $safe = trim($safe, '_-');

        return $safe;
    }

    private function sanitizeStickerFileName(?string $sticker): ?string
    {
        $sticker = is_string($sticker) ? trim($sticker) : '';
        if ($sticker === '') {
            return null;
        }

        if (!preg_match('/^[A-Za-z0-9_-]+\\.png$/', $sticker)) {
            return null;
        }

        return $sticker;
    }

    private function parseCssColorToHex(?string $cssColor): ?string
    {
        if (!is_string($cssColor)) {
            return null;
        }

        $cssColor = trim($cssColor);
        if ($cssColor === '') {
            return null;
        }

        $named = [
            'red' => 'FF0000',
            'purple' => '800080',
            'blue' => '0000FF',
            'navy' => '000080',
        ];
        if (isset($named[$cssColor])) {
            return $named[$cssColor];
        }

        // #RRGGBB
        if (preg_match('/^#?([0-9a-fA-F]{6})$/', $cssColor, $m)) {
            return strtoupper($m[1]);
        }

        // rgb(r,g,b)
        if (preg_match('/^rgb\\(\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*\\)$/i', $cssColor, $m)) {
            $r = max(0, min(255, (int) $m[1]));
            $g = max(0, min(255, (int) $m[2]));
            $b = max(0, min(255, (int) $m[3]));

            return sprintf('%02X%02X%02X', $r, $g, $b);
        }

        // rgba(r,g,b,a) -> blend with white (for Word highlight / safe hex)
        if (preg_match('/^rgba\\(\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*,\\s*([01](?:\\.\\d+)?)\\s*\\)$/i', $cssColor, $m)) {
            $r = max(0, min(255, (int) $m[1]));
            $g = max(0, min(255, (int) $m[2]));
            $b = max(0, min(255, (int) $m[3]));
            $a = (float) $m[4];

            $blend = function (int $channel) use ($a): int {
                return (int) round($a * $channel + (1 - $a) * 255);
            };

            $r2 = $blend($r);
            $g2 = $blend($g);
            $b2 = $blend($b);

            return sprintf('%02X%02X%02X', $r2, $g2, $b2);
        }

        return null;
    }

    private function stickerPublicPath(?string $sticker): ?string
    {
        $sticker = $this->sanitizeStickerFileName($sticker);
        if ($sticker === null) {
            return null;
        }

        $path = public_path('image/'.$sticker);
        if (!file_exists($path)) {
            return null;
        }

        return $path;
    }

    public function home()
    {
        return view('index');
    }

    public function pdff()
    {
        return view('pdf');
    }
    public function wordf()
    {
        return view('word');
    }
    public function textf()
    {
        return view('text');
    }
    
    public function regesterpage(){
        return view('regesterAppProject');
    }
    public function store(){
        //get user data
        $data=request()->all();
        //validate user data
        request()->validate([

            'email'=>['required','min:13','bail'],
            'password'=>['required','min:8' ,'bail','unique:infos'],
        ]);
         //conduct session for users
         request()->session()->flash('status','Task was successful');
         //store session
         request()->session()->reflash();
        //store data in database
        $object=new Info;
        $object->email=request()->email;
        $object->password=Hash::make(request()->password);
        $object->id=request()->id;
        $object->save();
        session(['user_id'=>$object->id]);
        session(['user_email'=>$object->email]);
        return to_route('index');
    }
    public function saveFiles(){
         //thisa file for save only pdf file in database
         //conducte validation
         request()->validate([
            'file_name'=>['required','string','max:80','regex:/^[A-Za-z0-9_-]+$/','unique:files,file_name'],
            'content'=>['required','string','max:50000'],

            // Styling options from the editor UI
            'text_color'=>['nullable','string','max:20'],
            'bg_color'=>['nullable','string','max:80'],
            'font_style'=>['nullable','string','max:20','in:normal,italic,oblique'],
            'is_bold'=>['nullable','in:0,1'],
            'sticker'=>['nullable','string','max:40'],
         ]);
         $store_file_info=new File;
         $store_file_info->file_name=$this->sanitizeFileName((string) request()->file_name);
         if ($store_file_info->file_name === '') {
            abort(422, 'Invalid file_name.');
         }
         $content=request()->content;
         $store_file_info->content=$content;

         $textColorHex = $this->parseCssColorToHex(request()->input('text_color'));
         $bgColorHex = $this->parseCssColorToHex(request()->input('bg_color'));
         $fontStyle = request()->input('font_style','normal');
         $isBold = request()->input('is_bold','0') === '1';
         $stickerFile = $this->sanitizeStickerFileName(request()->input('sticker'));
         $stickerPath = $this->stickerPublicPath($stickerFile);
         $stickerDataUri = null;
         if ($stickerPath !== null) {
            $imageBytes = @file_get_contents($stickerPath);
            if ($imageBytes !== false) {
                $stickerDataUri = 'data:image/png;base64,'.base64_encode($imageBytes);
            }
         }

         //create file that hold file_name 'from user added' as well as the content 
         $user_file = Pdf::loadView('pdfFile',[
            'file_name'=>$store_file_info->file_name,
            'file_content'=>$store_file_info->content,
            'text_color_hex'=>$textColorHex,
            'bg_color_hex'=>$bgColorHex,
            'font_style'=>$fontStyle,
            'is_bold'=>$isBold,
            'sticker_data_uri'=>$stickerDataUri
         ]);
         $pdfPath='pdfs/'.$store_file_info->file_name.'.pdf';
         Storage::disk('public')->put($pdfPath,$user_file->output());
         $store_file_info->user_file=$pdfPath;
         $store_file_info->info_id=$this->requireUserId();
         $store_file_info->save();
            return view('saveContent',[
                'saved_pdf_url'=>asset('storage/'.$pdfPath),
                'saved_pdf_name'=>$store_file_info->file_name.'.pdf'
            ]);
        //return view('pdfFile',['file_name'=>$store_file_info->file_name,'content'=>$store_file_info->content]);

    }
    public function fileStores()
    {//conduct finding the files for specific user with unique id 
    $files = File::where('info_id', $this->requireUserId())->get();
    $filepdf = $files->filter(function ($file) {
        if (!is_string($file->user_file ?? null)) {
            return false;
        }

        // Only allow files we write: pdfs/*.pdf, words/*.docx, texts/*.txt
        return (bool) preg_match('/^(pdfs|words|texts)\/[A-Za-z0-9_-]+\.(pdf|docx|txt)$/', $file->user_file);
    })->values();
    return view('myFiles', compact('filepdf'));

    }
    public function wordStoreFile()
    {
        request()->validate([
            'content'=>['required','string','max:50000'],
            'file_name'=>['required','string','max:80','regex:/^[A-Za-z0-9_-]+$/','unique:files,file_name'],
            'text_color'=>['nullable','string','max:20'],
            'bg_color'=>['nullable','string','max:80'],
            'font_style'=>['nullable','string','max:20','in:normal,italic,oblique'],
            'is_bold'=>['nullable','in:0,1'],
            'sticker'=>['nullable','string','max:40'],
        ]); 
        $wobject=new File;
        $wobject->file_name=$this->sanitizeFileName((string) request()->file_name);
        if ($wobject->file_name === '') {
            abort(422, 'Invalid file_name.');
        }
        $wobject->content=request()->content;

        $textColorHex = $this->parseCssColorToHex(request()->input('text_color'));
        $bgColorHex = $this->parseCssColorToHex(request()->input('bg_color'));
        $fontStyle = request()->input('font_style','normal');
        $isBold = request()->input('is_bold','0') === '1';
        $stickerFile = $this->sanitizeStickerFileName(request()->input('sticker'));
        $stickerPath = $this->stickerPublicPath($stickerFile);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $textStyle = [];
        if ($textColorHex !== null) {
            $textStyle['color'] = $textColorHex;
        }
        if ($bgColorHex !== null) {
            $textStyle['bgColor'] = $bgColorHex;
        }
        if ($isBold) {
            $textStyle['bold'] = true;
        }
        if ($fontStyle === 'italic' || $fontStyle === 'oblique') {
            $textStyle['italic'] = true;
        }

        // Add sticker as a visible image (Word doesn't support page background via PhpWord here)
        if ($stickerPath !== null) {
            $section->addImage($stickerPath, [
                'width' => 200,
                'height' => 80,
            ]);
            $section->addTextBreak();
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $wobject->content);
        $total = is_array($lines) ? count($lines) : 0;
        for ($i = 0; $i < $total; $i++) {
            $line = $lines[$i] ?? '';
            $section->addText($line, $textStyle);
            if ($i < $total - 1) {
                $section->addTextBreak();
            }
        }

        $tempPath = storage_path('app/temp_'.$wobject->file_name.'.docx');
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempPath);

        $wordPath = 'words/'.$wobject->file_name.'.docx';
        Storage::disk('public')->put($wordPath, file_get_contents($tempPath));
        if (file_exists($tempPath)) {
            unlink($tempPath);
        }

        $wobject->user_file=$wordPath;
        $wobject->info_id=$this->requireUserId();
        $wobject->save();

        return view('saveContent',[
            'saved_word_url'=>asset('storage/'.$wordPath),
            'saved_word_name'=>$wobject->file_name.'.docx'
        ]);
    }
    public function textStorefile()
    {
        request()->validate([
            'content'=>['required','string','max:50000'],
            'file_name'=>['required','string','max:80','regex:/^[A-Za-z0-9_-]+$/','unique:files,file_name'],

            'text_color'=>['nullable','string','max:20'],
            'bg_color'=>['nullable','string','max:80'],
            'font_style'=>['nullable','string','max:20','in:normal,italic,oblique'],
            'is_bold'=>['nullable','in:0,1'],
            'sticker'=>['nullable','string','max:40'],
        ]);
        $tobject=new File;
        $tobject->content=request()->content;

        $textColorCss = request()->input('text_color');
        $bgColorCss = request()->input('bg_color');
        $fontStyle = request()->input('font_style','normal');
        $isBold = request()->input('is_bold','0') === '1';
        $stickerFile = $this->sanitizeStickerFileName(request()->input('sticker'));

        $meta = [];
        if ($textColorCss) {
            $meta[] = 'Text Color: '.$textColorCss;
        }
        if ($bgColorCss) {
            $meta[] = 'Background Color: '.$bgColorCss;
        }
        if ($fontStyle) {
            $meta[] = 'Font Style: '.$fontStyle;
        }
        $meta[] = 'Bold: '.($isBold ? 'Yes' : 'No');
        if ($stickerFile) {
            $meta[] = 'Sticker: '.$stickerFile;
        }
        $metaText = implode("\n", $meta)."\n\n";
        $tobject->file_name=$this->sanitizeFileName((string) request()->file_name);
        if ($tobject->file_name === '') {
            abort(422, 'Invalid file_name.');
        }

        $textPath = 'texts/'.$tobject->file_name.'.txt';
        Storage::disk('public')->put($textPath, $metaText.$tobject->content);
        $tobject->user_file=$textPath;
        $tobject->info_id=$this->requireUserId();
        $tobject->save();

        return view('saveContent',[
            'saved_text_url'=>asset('storage/'.$textPath),
            'saved_text_name'=>$tobject->file_name.'.txt'
        ]);
    }
     
    public function controllCommentes()
    { 
        request()->validate([
            'comment'=>['required','max:1000']
        ]);
        $commentData=request()->all();
        $commentObject=new Comment;
        $commentObject->comment=request()->comment;
        $commentObject->created_at=request()->created_at;
        request()->session()->flash('status','Task was sucessful');
        request()->session()->reflash();
        $commentObject->save();
        return to_route('commentes');
    }
    
    public function show()
    {
        $messeges=Comment::all();
        return  view('commentes',['messges'=>$messeges]);
    }


}
