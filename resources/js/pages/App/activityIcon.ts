import {
    Bike, BookOpen, Car, Coffee, Dumbbell, Fuel, Gift, Laptop, PawPrint, Pizza,
    Scissors, Shirt, Smartphone, Stethoscope, TrainFront, Trees,
    Banknote, BriefcaseBusiness, Bus, Clapperboard, Droplets, GraduationCap, HandCoins,
    HeartPulse, House, Landmark, Pill, Plane, ReceiptText, ShoppingBag, ShoppingCart,
    TrendingUp, Tv, Utensils, Wifi, Wrench, Zap,
} from "lucide-vue-next";

const categories = new Map([
    ["salario", BriefcaseBusiness],
    ["investimento", TrendingUp],
    ["emprestimo", HandCoins],
    ["outras receitas", Banknote],
    ["alimentacao", Utensils],
    ["aluguel", House],
    ["compras", ShoppingBag],
    ["educacao", GraduationCap],
    ["entretenimento", Clapperboard],
    ["impostos e taxas", Landmark],
    ["saude", HeartPulse],
    ["servicos", Wrench],
    ["viagem", Plane],
    ["outras despesas", ReceiptText],
    ["transporte", Bus],
    ["moradia", House],
]);

// Uma mesma categoria pode reunir lançamentos bem diferentes, como internet e energia.
const details = [
    [/\bsalario\b/, BriefcaseBusiness],
    [/\b(freelance|freela|consultoria)\b/, Laptop],
    [/\b(cafe|cafeteria|padaria)\b/, Coffee],
    [/\b(pizza|pizzaria|delivery|ifood)\b/, Pizza],
    [/\b(gasolina|combustivel|etanol|diesel)\b/, Fuel],
    [/\b(uber|taxi|estacionamento|carro)\b/, Car],
    [/\b(metro|trem)\b/, TrainFront],
    [/\b(bike|bicicleta)\b/, Bike],
    [/\b(celular|telefonia|telefone)\b/, Smartphone],
    [/\b(academia|pilates)\b/, Dumbbell],
    [/\b(medico|dentista|hospital|consulta)\b/, Stethoscope],
    [/\b(pet|petshop|veterinario|racao)\b/, PawPrint],
    [/\b(livro|livros|livraria)\b/, BookOpen],
    [/\b(roupa|roupas|vestuario)\b/, Shirt],
    [/\b(barbearia|cabeleireiro|salao)\b/, Scissors],
    [/\b(presente|presentes)\b/, Gift],
    [/\b(parque|passeio)\b/, Trees],
    [/\b(supermercado|mercado|mercearia|hortifruti)\b/, ShoppingCart],
    [/\b(energia|eletricidade|luz)\b/, Zap],
    [/\b(internet|wi-fi|wifi)\b/, Wifi],
    [/\b(agua|saneamento)\b/, Droplets],
    [/\b(farmacia|drogaria)\b/, Pill],
    [/\b(streaming|netflix)\b/, Tv],
] as const;

function normalize(text: string) {
    return text.trim().toLowerCase().normalize("NFD").replace(/\p{M}/gu, "");
}

export function activityIcon(row: { category: string; description: string; type: "income" | "expense" }) {
    const category = normalize(row.category);
    const description = normalize(row.description);
    const specific = details.find(([pattern]) => pattern.test(category) || pattern.test(description));
    return specific?.[1] ?? categories.get(category) ?? (row.type === "income" ? Banknote : ReceiptText);
}
