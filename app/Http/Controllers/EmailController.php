<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailController extends Controller
{
    public function sendEmail(Request $request)
    {
        // Simple Honeypot Check
        if ($request->filled('website')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Your message has been sent successfully!'
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'message' => 'nullable|string',
            'form_type' => 'required|string'
        ]);

        $name = $request->name;
        $email = $request->email;
        $phone = $request->phone;
        $message = $request->message;
        $formType = $request->form_type;

        // Determine subject based on form type
        $subject = "New Inquiry from Scafmos Website";
        if ($formType == 'career') {
            $subject = "New Career Application - " . $name;
        } elseif ($formType == 'contact') {
            $subject = "New Contact Us Inquiry - " . $name;
        } elseif ($formType == 'home') {
            $subject = "New Get In Touch Request - " . $name;
        } elseif ($formType == 'service_inquiry') {
            $subject = "New Service/Quote Inquiry - " . $name;
        } elseif ($formType == 'blog') {
            $subject = "New Inquiry from Blog - " . $name;
        } elseif ($formType == 'projects') {
            $subject = "New Inquiry from Projects Page - " . $name;
        }

        $mail = new PHPMailer(true);

        try {
            // Initial configuration check
            $useSMTP = (env('MAIL_HOST') && env('MAIL_HOST') !== '127.0.0.1' && env('MAIL_USERNAME'));

            if ($useSMTP) {
                $mail->isSMTP();
                $mail->SMTPDebug  = 2; // Enable detailed debug output
                $mail->Debugoutput = function($str, $level) {
                    \Log::debug("SMTP Debug: $str");
                };
                $mail->Host       = env('MAIL_HOST');
                $mail->SMTPAuth   = true;
                $mail->Username   = env('MAIL_USERNAME');
                $mail->Password   = env('MAIL_PASSWORD');
                $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'ssl');
                $mail->Port       = env('MAIL_PORT', 465);
                $mail->Timeout    = 20; 
            } else {
                // Try isMail first, but catch if it's missing/disabled
                if (function_exists('mail')) {
                    $mail->isMail();
                } else {
                    $mail->isSendmail();
                }
            }

            // Recipients
            $mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@scafmos.ae'), env('MAIL_FROM_NAME', 'Scafmos Website'));
            $mail->addAddress('sales@scafmos.ae');
            $mail->addAddress('info@scafmos.ae');
            $mail->addReplyTo($email, $name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = view('emails.form-submission', [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'userMessage' => $message,
                'formType' => $formType,
                'subject' => $subject
            ])->render();

            try {
                $mail->send();
            } catch (Exception $e) {
                \Log::warning("SMTP Failed, falling back to mail(): " . $e->getMessage());
                // If SMTP failed, try one last time with PHP mail()
                if ($useSMTP) {
                    $mail->isMail();
                    $mail->send();
                } else {
                    throw $e;
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Your message has been sent successfully! We will get back to you soon.'
            ]);

        } catch (Exception $e) {
            \Log::error("Mail Error: " . $e->getMessage());
            
            $errorMessage = env('APP_DEBUG') 
                ? "Message could not be sent. Mailer Error: {$mail->ErrorInfo}" 
                : "Message could not be sent. Please try again later or contact us directly.";

            return response()->json([
                'status' => 'error',
                'message' => $errorMessage
            ], 500);
        }
    }
}
