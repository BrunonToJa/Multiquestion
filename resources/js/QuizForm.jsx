import { useState } from 'react';

export default function QuizForm({ action, csrf, questions }) {
    const [selected, setSelected] = useState({});
    const answered = Object.keys(selected).length;
    const percent = Math.round((answered / questions.length) * 100);

    return (
        <form method="POST" action={action}>
            <input type="hidden" name="_token" value={csrf} />

            <div className="progress">
                <div className="progress-bar" style={{ width: `${percent}%` }} />
            </div>
            <p className="progress-text">Odpowiedzi: {answered} / {questions.length}</p>

            {questions.map((q, i) => (
                <fieldset key={q.id} className={selected[q.id] ? 'question done' : 'question'}>
                    <legend>Pytanie {i + 1}</legend>
                    <p className="question-text">{q.content}</p>
                    {q.answers.map((a) => (
                        <label key={a.id} className={selected[q.id] === a.id ? 'option chosen' : 'option'}>
                            <input
                                type="radio"
                                name={`answers[${q.id}]`}
                                value={a.id}
                                onChange={() => setSelected({ ...selected, [q.id]: a.id })}
                            />
                            {a.content}
                        </label>
                    ))}
                </fieldset>
            ))}

            <button type="submit" disabled={answered < questions.length}>Sprawdź wynik</button>
        </form>
    );
}
