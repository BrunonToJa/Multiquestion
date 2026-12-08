import { createRoot } from 'react-dom/client';
import QuizForm from './QuizForm';

const el = document.getElementById('quiz-form');

if (el) {
    createRoot(el).render(
        <QuizForm
            action={el.dataset.action}
            csrf={el.dataset.csrf}
            questions={JSON.parse(el.dataset.questions)}
        />
    );
}